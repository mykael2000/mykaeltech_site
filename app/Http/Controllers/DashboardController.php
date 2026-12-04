<?php

namespace App\Http\Controllers;

use App\Models\Certification;
use App\Models\CommunityMember;
use App\Models\Education;
use App\Models\Experience;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $member = Auth::user()->communityMember()->with(['experiences', 'educations', 'certifications'])->first();

        return view('dashboard.index', [
            'member' => $member,
            'cvReady' => $member && $member->experiences->isNotEmpty(),
        ]);
    }

    public function editProfile(): View
    {
        return view('dashboard.profile', [
            'member' => Auth::user()->communityMember,
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $member = Auth::user()->communityMember;

        $validated = $request->validate([
            'username' => ['required', 'alpha_dash', 'max:60', 'unique:community_members,username,'.$member->id],
            'headline' => ['nullable', 'string', 'max:160'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'company' => ['nullable', 'string', 'max:120'],
            'location' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:50'],
            'skills' => ['nullable', 'string', 'max:500'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'github_url' => ['nullable', 'url', 'max:255'],
            'twitter_url' => ['nullable', 'url', 'max:255'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'is_public' => ['nullable', 'boolean'],
        ]);

        $validated['skills'] = ! empty($validated['skills'])
            ? array_values(array_filter(array_map('trim', explode(',', $validated['skills']))))
            : null;
        $validated['is_public'] = $request->boolean('is_public');

        $member->update($validated);

        return back()->with('success', 'Profile updated successfully.');
    }

    public function editCv(): View
    {
        $member = Auth::user()->communityMember()->with(['experiences', 'educations', 'certifications'])->firstOrFail();

        return view('dashboard.cv', [
            'member' => $member,
            'presetSkills' => self::PRESET_SKILLS,
        ]);
    }

    public const PRESET_SKILLS = [
        'Programming' => ['PHP', 'JavaScript', 'TypeScript', 'Python', 'Java', 'C#', 'Go', 'Rust', 'C++', 'Ruby', 'Swift', 'Kotlin'],
        'Frontend' => ['HTML/CSS', 'React', 'Vue.js', 'Angular', 'Tailwind CSS', 'Bootstrap', 'Sass', 'Next.js'],
        'Backend' => ['Laravel', 'Node.js', 'Django', 'Flask', 'Express', 'ASP.NET', 'Spring Boot', 'REST APIs', 'GraphQL', 'Microservices'],
        'Databases' => ['MySQL', 'PostgreSQL', 'SQLite', 'MongoDB', 'Redis', 'SQL Server', 'Oracle', 'Firebase'],
        'Tools & Cloud' => ['Git', 'GitHub', 'Docker', 'AWS', 'Azure', 'Google Cloud', 'Linux', 'CI/CD', 'Figma', 'Jira', 'Agile/Scrum'],
        'Other' => ['UI/UX Design', 'Cybersecurity', 'DevOps', 'Testing (PHPUnit/Jest)', 'Accounting', 'Bookkeeping', 'QuickBooks', 'Excel', 'Project Management', 'Technical Support', 'Teaching/Mentoring', 'Digital Marketing'],
    ];

    public function updateSkills(Request $request): RedirectResponse
    {
        $member = Auth::user()->communityMember;

        $validated = $request->validate([
            'skills' => ['nullable', 'array', 'max:100'],
            'skills.*' => ['string', 'max:60'],
            'custom_skills' => ['nullable', 'string', 'max:500'],
        ]);

        $skills = collect($validated['skills'] ?? [])
            ->merge(array_map('trim', explode(',', $validated['custom_skills'] ?? '')))
            ->filter()
            ->map(fn ($s) => Str::limit($s, 60, ''))
            ->unique(fn ($s) => mb_strtolower($s))
            ->values()
            ->all();

        $member->update(['skills' => $skills ?: null]);

        return back()->with('success', 'Skills updated.');
    }

    public function storeExperience(Request $request): RedirectResponse
    {
        $member = Auth::user()->communityMember;

        $validated = $request->validate([
            'company' => ['required', 'string', 'max:120'],
            'position' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_current' => ['nullable', 'boolean'],
        ]);

        $validated['is_current'] = $request->boolean('is_current');
        if ($validated['is_current']) {
            $validated['end_date'] = null;
        }

        $member->experiences()->create($validated);

        return back()->with('success', 'Experience added.');
    }

    public function storeEducation(Request $request): RedirectResponse
    {
        $member = Auth::user()->communityMember;

        $validated = $request->validate([
            'institution' => ['required', 'string', 'max:160'],
            'degree' => ['nullable', 'string', 'max:160'],
            'field' => ['nullable', 'string', 'max:160'],
            'start_year' => ['nullable', 'digits:4', 'integer', 'min:1950', 'max:2100'],
            'end_year' => ['nullable', 'digits:4', 'integer', 'min:1950', 'max:2100'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $member->educations()->create($validated);

        return back()->with('success', 'Education added.');
    }

    public function storeCertification(Request $request): RedirectResponse
    {
        $member = Auth::user()->communityMember;

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'issuer' => ['nullable', 'string', 'max:160'],
            'issue_date' => ['nullable', 'date'],
            'credential_url' => ['nullable', 'url', 'max:255'],
        ]);

        $member->certifications()->create($validated);

        return back()->with('success', 'Certification added.');
    }

    public function generateCvContent(Request $request)
    {
        $validated = $request->validate([
            'prompt' => ['required', 'string', 'min:10', 'max:1000'],
            'company' => ['nullable', 'string', 'max:120'],
            'position' => ['nullable', 'string', 'max:120'],
        ]);

        $apiKey = config('services.ai.api_key');
        if (empty($apiKey)) {
            return response()->json([
                'message' => 'AI assist is not configured yet. Ask the site admin to set AI_API_KEY.',
            ], 503);
        }

        $role = trim(($validated['position'] ?? '').' at '.($validated['company'] ?? ''));
        $system = 'You write concise, professional CV bullet-style experience descriptions. '
            .'Output plain text only: 2-4 short bullet points starting with action verbs, '
            .'no headings, no markdown, max 600 characters total.';
        $user = "Role: {$role}\n\nWhat I did: {$validated['prompt']}\n\nWrite the CV description.";

        try {
            $response = Http::withToken($apiKey)
                ->timeout(30)
                ->post(rtrim(config('services.ai.base_url'), '/').'/chat/completions', [
                    'model' => config('services.ai.model'),
                    'messages' => [
                        ['role' => 'system', 'content' => $system],
                        ['role' => 'user', 'content' => $user],
                    ],
                    'max_completion_tokens' => 1500,
                ]);
        } catch (\Throwable $e) {
            return response()->json(['message' => 'AI request failed: '.$e->getMessage()], 502);
        }

        $text = $response->json('choices.0.message.content');
        if (! $response->successful() || ! is_string($text) || trim($text) === '') {
            return response()->json(['message' => 'AI request failed — please try again.'], 502);
        }

        return response()->json(['description' => trim($text)]);
    }

    public function destroyExperience(Experience $experience): RedirectResponse
    {
        $this->authorizeOwned($experience->community_member_id);

        $experience->delete();

        return back()->with('success', 'Experience removed.');
    }

    public function destroyEducation(Education $education): RedirectResponse
    {
        $this->authorizeOwned($education->community_member_id);

        $education->delete();

        return back()->with('success', 'Education removed.');
    }

    public function destroyCertification(Certification $certification): RedirectResponse
    {
        $this->authorizeOwned($certification->community_member_id);

        $certification->delete();

        return back()->with('success', 'Certification removed.');
    }

    private function authorizeOwned(?int $memberId): void
    {
        abort_unless($memberId && $memberId === Auth::user()->communityMember?->id, 403);
    }
}
