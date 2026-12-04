<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\TechFact;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminContentController extends Controller
{
    /**
     * Resource definitions. `fields` drive both validation-ish handling and the form.
     * Types: text, textarea, url, email, number, date, datetime, checkbox, select, tags, image.
     */
    private function resources(): array
    {
        return [
            'services' => [
                'label' => 'Services', 'icon' => '🧩', 'model' => Service::class,
                'title_field' => 'title', 'columns' => ['title', 'category', 'starting_price', 'is_active'],
                'fields' => [
                    ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'required' => true],
                    ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'help' => 'Auto-generated from title if blank'],
                    ['name' => 'icon', 'label' => 'Icon (emoji or name)', 'type' => 'text'],
                    ['name' => 'category', 'label' => 'Category', 'type' => 'text'],
                    ['name' => 'short_description', 'label' => 'Short description', 'type' => 'textarea', 'rows' => 2],
                    ['name' => 'description', 'label' => 'Full description', 'type' => 'textarea', 'rows' => 5],
                    ['name' => 'features', 'label' => 'Features (comma-separated)', 'type' => 'tags'],
                    ['name' => 'starting_price', 'label' => 'Starting price', 'type' => 'text'],
                    ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number'],
                    ['name' => 'is_featured', 'label' => 'Featured', 'type' => 'checkbox'],
                    ['name' => 'is_active', 'label' => 'Active (visible on site)', 'type' => 'checkbox'],
                ],
            ],
            'projects' => [
                'label' => 'Portfolio / Projects', 'icon' => '💼', 'model' => Project::class,
                'title_field' => 'title', 'columns' => ['title', 'category', 'status', 'is_active'],
                'fields' => [
                    ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'required' => true],
                    ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'help' => 'Auto-generated from title if blank'],
                    ['name' => 'category', 'label' => 'Category', 'type' => 'text'],
                    ['name' => 'short_description', 'label' => 'Short description', 'type' => 'textarea', 'rows' => 2],
                    ['name' => 'description', 'label' => 'Full description', 'type' => 'textarea', 'rows' => 5],
                    ['name' => 'cover_photo', 'label' => 'Cover image', 'type' => 'image'],
                    ['name' => 'tech_stack', 'label' => 'Technologies (comma-separated)', 'type' => 'tags'],
                    ['name' => 'external_url', 'label' => 'Live URL', 'type' => 'url'],
                    ['name' => 'github_url', 'label' => 'GitHub URL', 'type' => 'url'],
                    ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['Live', 'In Progress', 'Completed', 'Concept']],
                    ['name' => 'duration', 'label' => 'Duration', 'type' => 'text', 'help' => 'e.g. 3 months'],
                    ['name' => 'challenges', 'label' => 'Challenges faced', 'type' => 'textarea', 'rows' => 3],
                    ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number'],
                    ['name' => 'is_featured', 'label' => 'Featured', 'type' => 'checkbox'],
                    ['name' => 'is_active', 'label' => 'Active (visible on site)', 'type' => 'checkbox'],
                ],
            ],
            'posts' => [
                'label' => 'Learn / Blog posts', 'icon' => '📝', 'model' => Post::class,
                'title_field' => 'title', 'columns' => ['title', 'type', 'published_at', 'is_published'],
                'fields' => [
                    ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'required' => true],
                    ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'help' => 'Auto-generated from title if blank'],
                    ['name' => 'type', 'label' => 'Type', 'type' => 'select', 'options' => ['article' => 'Article', 'tutorial' => 'Tutorial', 'news' => 'News', 'announcement' => 'Announcement']],
                    ['name' => 'excerpt', 'label' => 'Excerpt', 'type' => 'textarea', 'rows' => 2],
                    ['name' => 'content', 'label' => 'Content', 'type' => 'textarea', 'rows' => 10],
                    ['name' => 'cover_image', 'label' => 'Cover image', 'type' => 'image'],
                    ['name' => 'published_at', 'label' => 'Publish date', 'type' => 'datetime'],
                    ['name' => 'is_published', 'label' => 'Published', 'type' => 'checkbox'],
                    ['name' => 'is_featured', 'label' => 'Featured', 'type' => 'checkbox'],
                ],
            ],
            'events' => [
                'label' => 'Events', 'icon' => '📅', 'model' => Event::class,
                'title_field' => 'title', 'columns' => ['title', 'starts_at', 'location', 'is_published'],
                'fields' => [
                    ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'required' => true],
                    ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'rows' => 5],
                    ['name' => 'location', 'label' => 'Location', 'type' => 'text'],
                    ['name' => 'registration_url', 'label' => 'Registration URL', 'type' => 'url'],
                    ['name' => 'cover_image', 'label' => 'Cover image', 'type' => 'image'],
                    ['name' => 'starts_at', 'label' => 'Starts at', 'type' => 'datetime'],
                    ['name' => 'ends_at', 'label' => 'Ends at', 'type' => 'datetime'],
                    ['name' => 'is_published', 'label' => 'Published', 'type' => 'checkbox'],
                ],
            ],
            'team' => [
                'label' => 'Team members', 'icon' => '👥', 'model' => TeamMember::class,
                'title_field' => 'name', 'columns' => ['name', 'role', 'is_active'],
                'fields' => [
                    ['name' => 'name', 'label' => 'Name', 'type' => 'text', 'required' => true],
                    ['name' => 'role', 'label' => 'Role / title', 'type' => 'text'],
                    ['name' => 'bio', 'label' => 'Bio', 'type' => 'textarea', 'rows' => 4],
                    ['name' => 'photo_path', 'label' => 'Photo', 'type' => 'image'],
                    ['name' => 'email', 'label' => 'Email', 'type' => 'email'],
                    ['name' => 'linkedin_url', 'label' => 'LinkedIn URL', 'type' => 'url'],
                    ['name' => 'github_url', 'label' => 'GitHub URL', 'type' => 'url'],
                    ['name' => 'twitter_url', 'label' => 'X / Twitter URL', 'type' => 'url'],
                    ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number'],
                    ['name' => 'is_active', 'label' => 'Active (visible on site)', 'type' => 'checkbox'],
                ],
            ],
            'testimonials' => [
                'label' => 'Testimonials', 'icon' => '💬', 'model' => Testimonial::class,
                'title_field' => 'author_name', 'columns' => ['author_name', 'author_role', 'rating', 'is_active'],
                'fields' => [
                    ['name' => 'author_name', 'label' => 'Name', 'type' => 'text', 'required' => true],
                    ['name' => 'author_role', 'label' => 'Role / title', 'type' => 'text'],
                    ['name' => 'company', 'label' => 'Company', 'type' => 'text'],
                    ['name' => 'content', 'label' => 'Testimonial', 'type' => 'textarea', 'rows' => 4],
                    ['name' => 'rating', 'label' => 'Rating (1-5)', 'type' => 'number'],
                    ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number'],
                    ['name' => 'is_active', 'label' => 'Active (visible on site)', 'type' => 'checkbox'],
                ],
            ],
            'tech-facts' => [
                'label' => 'Tech facts', 'icon' => '🤖', 'model' => TechFact::class,
                'title_field' => 'fact', 'columns' => ['fact', 'category', 'published_at'],
                'fields' => [
                    ['name' => 'fact', 'label' => 'Fact', 'type' => 'textarea', 'rows' => 3, 'required' => true],
                    ['name' => 'source_url', 'label' => 'Source URL', 'type' => 'url'],
                    ['name' => 'author', 'label' => 'Author', 'type' => 'text'],
                    ['name' => 'category', 'label' => 'Category', 'type' => 'text'],
                    ['name' => 'published_at', 'label' => 'Publish date', 'type' => 'datetime'],
                ],
            ],
        ];
    }

    private function resource(string $key): array
    {
        $resources = $this->resources();
        abort_unless(isset($resources[$key]), 404);

        return $resources[$key];
    }

    public function index(string $resource): View
    {
        $res = $this->resource($resource);
        $model = $res['model'];
        $items = $model::latest()->paginate(20);

        return view('admin.content.index', compact('res', 'resource', 'items'));
    }

    public function create(string $resource): View
    {
        $res = $this->resource($resource);

        return view('admin.content.form', ['res' => $res, 'resource' => $resource, 'item' => null]);
    }

    public function store(Request $request, string $resource): RedirectResponse
    {
        $res = $this->resource($resource);
        $model = $res['model'];
        $data = $this->validated($request, $res);

        if ($model === Post::class) {
            $data['user_id'] = $request->user()->id;
        }

        $model::create($data);

        return redirect()->route('admin.resource.index', $resource)
            ->with('success', $res['label'].' item created.');
    }

    public function edit(string $resource, int $id): View
    {
        $res = $this->resource($resource);
        $item = ($res['model'])::findOrFail($id);

        return view('admin.content.form', ['res' => $res, 'resource' => $resource, 'item' => $item]);
    }

    public function update(Request $request, string $resource, int $id): RedirectResponse
    {
        $res = $this->resource($resource);
        $item = ($res['model'])::findOrFail($id);
        $item->update($this->validated($request, $res));

        return redirect()->route('admin.resource.index', $resource)
            ->with('success', $res['label'].' item updated.');
    }

    public function destroy(string $resource, int $id): RedirectResponse
    {
        $res = $this->resource($resource);
        ($res['model'])::findOrFail($id)->delete();

        return back()->with('success', $res['label'].' item deleted.');
    }

    /**
     * Pull + normalize values from the request based on field definitions.
     */
    private function validated(Request $request, array $res): array
    {
        $data = [];

        foreach ($res['fields'] as $field) {
            $name = $field['name'];
            $type = $field['type'];

            if ($type === 'checkbox') {
                $data[$name] = $request->boolean($name);
                continue;
            }

            $value = $request->input($name);

            if ($type === 'image') {
                // File upload takes precedence; otherwise use the *_url text field.
                if ($request->hasFile($name)) {
                    $request->validate([$name => 'image|max:4096']);
                    $dir = public_path('uploads/content/'.\Illuminate\Support\Str::slug($res['label']));
                    if (! is_dir($dir)) {
                        mkdir($dir, 0755, true);
                    }
                    $filename = $request->file($name)->hashName();
                    $request->file($name)->move($dir, $filename);
                    $value = '/uploads/content/'.\Illuminate\Support\Str::slug($res['label']).'/'.$filename;
                } elseif ($value === null || $value === '') {
                    $value = $request->input($name.'_url');
                }

                if ($value !== null && $value !== '') {
                    $data[$name] = $value;
                }
                continue;
            }

            if ($type === 'tags') {
                if ($value !== null && $value !== '') {
                    $items = array_values(array_filter(array_map('trim', explode(',', $value))));
                    $data[$name] = count($items) === 1 ? $items[0] : $items;
                } else {
                    $data[$name] = null;
                }
                continue;
            }

            if ($type === 'datetime' || $type === 'date') {
                $data[$name] = $value ? \Illuminate\Support\Carbon::parse($value) : null;
                continue;
            }

            if ($value !== null && $value !== '') {
                $data[$name] = $value;
            } elseif ($request->exists($name)) {
                $data[$name] = null;
            }
        }

        // Auto-slug
        if (in_array($res['model'], [Service::class, Project::class, Post::class], true)) {
            $slugField = collect($res['fields'])->firstWhere('name', 'slug');
            if ($slugField && empty($data['slug'])) {
                $titleField = $res['title_field'];
                $base = Str::slug($data[$titleField] ?? 'item');
                $model = $res['model'];
                $slug = $base;
                $i = 2;
                while ($model::where('slug', $slug)->exists()) {
                    $slug = $base.'-'.$i++;
                }
                $data['slug'] = $slug;
            }
        }

        return $data;
    }
}
