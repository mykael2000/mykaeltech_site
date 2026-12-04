<?php

namespace App\Http\Controllers;

use App\Mail\BulkCommunityMail;
use App\Models\NewsletterSubscriber;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'members' => \App\Models\CommunityMember::count(),
                'messages' => \App\Models\ContactMessage::where('is_read', false)->count(),
                'posts' => \App\Models\Post::count(),
                'projects' => \App\Models\Project::count(),
                'subscribers' => \App\Models\NewsletterSubscriber::where('is_active', true)->count(),
                'events' => \App\Models\Event::upcoming()->count(),
            ],
            'recentMessages' => \App\Models\ContactMessage::latest()->take(5)->get(),
        ]);
    }

    public function index(string $resource): View
    {
        $config = $this->config($resource);
        $model = $config['model'];
        $query = $model::query();

        if (isset($config['order'])) {
            $query->orderBy($config['order']);
        }

        $items = $query->latest()->paginate(25);

        return view('admin.index', [
            'config' => $config, 'resource' => $resource, 'items' => $items,
        ]);
    }

    public function create(string $resource): View
    {
        $config = $this->config($resource);

        return view('admin.form', [
            'config' => $config, 'resource' => $resource,
            'item' => new ($config['model']),
        ]);
    }

    public function store(Request $request, string $resource): RedirectResponse
    {
        $config = $this->config($resource);
        $data = $this->validated($request, $config);

        if (str_contains($config['model'], 'Models\\User') && empty($data['password'])) {
            $data['password'] = Hash::make(Str::random(16));
        }

        $config['model']::create($data);

        return redirect()->route('admin.resource.index', $resource)->with('success', 'Created.');
    }

    public function edit(string $resource, int $id): View
    {
        $config = $this->config($resource);
        $item = $config['model']::findOrFail($id);

        return view('admin.form', [
            'config' => $config, 'resource' => $resource, 'item' => $item,
        ]);
    }

    public function update(Request $request, string $resource, int $id): RedirectResponse
    {
        $config = $this->config($resource);
        $item = $config['model']::findOrFail($id);
        $data = $this->validated($request, $config);

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $item->update($data);

        return back()->with('success', 'Saved.');
    }

    public function destroy(string $resource, int $id): RedirectResponse
    {
        $config = $this->config($resource);
        $config['model']::findOrFail($id)->delete();

        return back()->with('success', 'Deleted.');
    }

    public function settings(): View
    {
        $settings = SiteSetting::query()->orderBy('group')->orderBy('key')->get()->groupBy('group');

        return view('admin.settings', ['groups' => $settings]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'settings' => ['nullable', 'array'],
            'settings.*' => ['nullable', 'string', 'max:5000'],
            'new_key' => ['nullable', 'string', 'max:120', 'regex:/^[a-z0-9_.-]+$/i'],
            'new_value' => ['nullable', 'string', 'max:5000'],
            'new_group' => ['nullable', 'string', 'max:60'],
        ]);

        foreach ($validated['settings'] ?? [] as $key => $value) {
            SiteSetting::set($key, $value, SiteSetting::query()->where('key', $key)->value('group') ?? 'general');
        }

        if (! empty($validated['new_key'])) {
            SiteSetting::set($validated['new_key'], $validated['new_value'] ?? '', $validated['new_group'] ?: 'general');
        }

        return back()->with('success', 'Settings saved.');
    }

    public function mailForm(): View
    {
        return view('admin.mail', [
            'audiences' => [
                'subscribers' => 'Newsletter subscribers ('.NewsletterSubscriber::where('is_active', true)->count().' active)',
                'users' => 'All registered users ('.User::count().')',
                'members' => 'Community members ('.\App\Models\CommunityMember::count().')',
            ],
            'defaultFrom' => config('mail.from.address'),
        ]);
    }

    public function sendBulkMail(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'audience' => ['required', 'in:subscribers,users,members'],
            'subject' => ['required', 'string', 'max:190'],
            'body' => ['required', 'string', 'max:20000'],
            'from_mode' => ['required', 'in:default,custom'],
            'from_email' => ['nullable', 'required_if:from_mode,custom', 'email', 'max:190'],
            'from_name' => ['nullable', 'string', 'max:120'],
        ]);

        $emails = match ($validated['audience']) {
            'subscribers' => NewsletterSubscriber::where('is_active', true)->pluck('email'),
            'users' => User::pluck('email'),
            'members' => \App\Models\CommunityMember::with('user')->get()->pluck('user.email')->filter()->values(),
        };

        if ($emails->isEmpty()) {
            return back()->withErrors(['audience' => 'No recipients in this audience.'])->withInput();
        }

        $fromAddress = $validated['from_mode'] === 'custom'
            ? $validated['from_email']
            : config('mail.from.address');
        $fromName = $validated['from_mode'] === 'custom' && ! empty($validated['from_name'])
            ? $validated['from_name']
            : config('mail.from.name');

        $mailable = (new BulkCommunityMail($validated['subject'], $validated['body']))
            ->from($fromAddress, $fromName);

        $sent = 0;
        $failed = 0;
        foreach ($emails->unique() as $email) {
            try {
                Mail::to($email)->send(clone $mailable);
                $sent++;
            } catch (\Throwable $e) {
                report($e);
                $failed++;
            }
        }

        return back()->with('success', "Bulk mail sent: {$sent} delivered".($failed ? ", {$failed} failed" : '').'.');
    }

    private function config(string $resource): array
    {
        return config('admin.resources.'.$resource)
            ?? abort(404, "Unknown resource: {$resource}");
    }

    private function validated(Request $request, array $config): array
    {
        $rules = [];
        foreach ($config['fields'] as $name => $field) {
            $rule = $field['rules'] ?? 'nullable';
            if ($field['type'] === 'password') {
                $rule = ($rule === 'nullable|min:8') ? 'nullable|min:8' : $rule;
            }
            if ($field['type'] === 'bool') {
                $rules[$name] = 'nullable|boolean';
            } elseif ($field['type'] === 'tags') {
                $rules[$name] = 'nullable'; // comma string from the form
            } else {
                $rules[$name] = $rule;
            }
        }

        $data = $request->validate($rules);

        foreach ($config['fields'] as $name => $field) {
            if ($field['type'] === 'bool') {
                $data[$name] = $request->boolean($name);
            } elseif ($field['type'] === 'tags') {
                $raw = $data[$name] ?? null;
                if (is_string($raw)) {
                    $data[$name] = array_values(array_filter(array_map('trim', explode(',', $raw))));
                } else {
                    $data[$name] = ! empty($raw)
                        ? array_values(array_filter(array_map('trim', (array) $raw)))
                        : null;
                }
            } elseif ($field['type'] === 'number' && ($data[$name] ?? '') === '') {
                $data[$name] = null;
            } elseif (($field['type'] === 'datetime' || $field['type'] === 'date') && empty($data[$name])) {
                $data[$name] = null;
            }
        }

        // auto-slug for models that need one
        if (array_key_exists('slug', $config['fields']) && empty($data['slug']) && ! empty($data['title'])) {
            $data['slug'] = Str::slug($data['title']).'-'.Str::lower(Str::random(4));
        }

        // drop blank password (means "keep current" on edit)
        if (array_key_exists('password', $data) && blank($data['password'])) {
            unset($data['password']);
        }

        return $data;
    }
}
