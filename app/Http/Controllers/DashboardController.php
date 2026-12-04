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
        'Programming' => ['PHP', 'JavaScript', 'TypeScript', 'Python', 'Java', 'C#', 'Go', 'Rust', 'C++', 'Ruby', 'Swift', 'Kotlin', 'Dart', 'Scala', 'Lua', 'Shell Scripting'],
        'Frontend' => ['HTML/CSS', 'React', 'Vue.js', 'Angular', 'Svelte', 'Tailwind CSS', 'Bootstrap', 'Sass', 'Next.js', 'Nuxt', 'jQuery', 'Responsive Design', 'Web Accessibility (WCAG)'],
        'Backend' => ['Laravel', 'Node.js', 'Django', 'Flask', 'Express', 'ASP.NET', 'Spring Boot', 'NestJS', 'Ruby on Rails', 'REST APIs', 'GraphQL', 'gRPC', 'Microservices', 'WebSockets', 'OAuth/JWT', 'Webhooks'],
        'Databases' => ['MySQL', 'PostgreSQL', 'SQLite', 'MongoDB', 'Redis', 'SQL Server', 'Oracle', 'Firebase', 'Supabase', 'DynamoDB', 'Elasticsearch', 'Database Design', 'Query Optimization'],
        'Mobile' => ['Flutter', 'React Native', 'Android (Kotlin)', 'iOS (Swift)', 'Progressive Web Apps'],
        'Tools & Cloud' => ['Git', 'GitHub', 'GitLab', 'Docker', 'Kubernetes', 'AWS', 'Azure', 'Google Cloud', 'Vercel', 'Netlify', 'Linux', 'CI/CD', 'Terraform', 'Nginx', 'Figma', 'Jira', 'Trello', 'Slack', 'Agile/Scrum', 'Scrum Master'],
        'Testing & Security' => ['PHPUnit', 'Jest', 'Cypress', 'Playwright', 'Selenium', 'Penetration Testing', 'OWASP', 'Cybersecurity', 'Network Security', 'Ethical Hacking', 'SIEM', 'Incident Response', 'Risk Assessment'],
        'Data & AI' => ['Data Analysis', 'Power BI', 'Tableau', 'Excel (Advanced)', 'SQL Reporting', 'Machine Learning', 'TensorFlow', 'PyTorch', 'OpenAI API', 'Prompt Engineering', 'Chatbots', 'Data Visualization', 'ETL Pipelines', 'Statistics'],
        'Soft Skills' => ['Communication', 'Leadership', 'Teamwork', 'Problem Solving', 'Critical Thinking', 'Time Management', 'Adaptability', 'Creativity', 'Emotional Intelligence', 'Negotiation', 'Conflict Resolution', 'Mentoring', 'Public Speaking', 'Decision Making', 'Customer Service', 'Networking', 'Presentation Skills', 'Attention to Detail', 'Stress Management', 'Cultural Awareness'],
        'Business & Finance' => ['Accounting', 'Bookkeeping', 'QuickBooks', 'Xero', 'Payroll', 'Financial Analysis', 'Budgeting', 'Tax Preparation', 'Audit Support', 'Project Management', 'Business Analysis', 'Entrepreneurship', 'Sales', 'Marketing Strategy', 'Digital Marketing', 'SEO', 'Social Media Management', 'Copywriting', 'Supply Chain', 'Inventory Management', 'Customer Relationship Management (CRM)', 'ERP Systems', 'Teaching/Mentoring', 'Curriculum Development', 'Technical Support', 'Technical Writing', 'Research', 'Grant Writing', 'Event Planning', 'Graphic Design', 'Content Creation', 'Translation', 'Office Administration', 'Recruitment', 'Human Resources', 'Legal Research', 'Healthcare Administration', 'Nutrition', 'Fitness Training'],
        'Design & Media' => ['UI/UX Design', 'Graphic Design', 'Figma', 'Adobe Photoshop', 'Adobe Illustrator', 'Adobe Premiere Pro', 'Video Editing', 'Photography', 'Videography', 'Music Production', 'Sound Design', '3D Modeling', 'Interior Design', 'Fashion Design', 'Architecture', 'Writing', 'Editing', 'Journalism', 'Blogging', 'Public Relations'],
        'Engineering & Trades' => ['Civil Engineering', 'Mechanical Engineering', 'Electrical Engineering', 'Electronics', 'HVAC', 'Plumbing', 'Carpentry', 'Welding', 'Automotive Repair', 'Machinery Operation', 'Construction Management', 'Surveying', 'Agriculture', 'Animal Care', 'Beauty & Cosmetology', 'Culinary Arts', 'Hospitality Management', 'Real Estate', 'Logistics', 'Warehouse Operations', 'Driving', 'Security Services', 'Cleaning Services', 'Childcare', 'Elder Care', 'Social Work'],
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
            'is_current' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['is_current'] = $request->boolean('is_current');
        if ($validated['is_current']) {
            $validated['end_year'] = null;
        }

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
