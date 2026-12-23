<nav class="flex-1 overflow-y-auto py-2">
    <div class="mb-1.5 mt-2 px-6">
        <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-400">Overview &amp; Content</p>
    </div>

    <a href="{{ route('admin.dashboard') }}" class="sidebar-link flex items-center">
        <span class="nav-icon"><i class="fas fa-chart-line"></i></span>
        <span>Dashboard</span>
    </a>

    <a href="{{ route('admin.slider.index') }}" class="sidebar-link flex items-center">
        <span class="nav-icon"><i class="fas fa-images"></i></span>
        <span>Manage Hero Video</span>
    </a>

    <a href="{{ route('admin.notice.index') }}" class="sidebar-link flex items-center">
        <span class="nav-icon"><i class="fas fa-bullhorn"></i></span>
        <span>Manage Notices</span>
    </a>

    <a href="{{ route('admin.event.index') }}" class="sidebar-link flex items-center">
        <span class="nav-icon"><i class="fas fa-calendar-day"></i></span>
        <span>Manage Events</span>
    </a>

    <a href="{{ route('admin.media-coverage.index') }}" class="sidebar-link flex items-center">
        <span class="nav-icon"><i class="fas fa-newspaper"></i></span>
        <span>Media Coverage</span>
    </a>

    {{-- Hidden for now (2026-12-11): Alumni Show. Pages still exist.
    <a href="{{ route('admin.alumni.index') }}" class="sidebar-link flex items-center">
        <span class="nav-icon"><i class="fas fa-user-graduate"></i></span>
        <span>Manage Alumni Show</span>
    </a>
    --}}

    <a href="{{ route('admin.gallery.index') }}" class="sidebar-link flex items-center">
        <span class="nav-icon"><i class="fas fa-photo-video"></i></span>
        <span>Manage Gallery</span>
    </a>

    {{-- Hidden for now (2026-12-11): Result, Download Section, Transfer Certificate, Educators, Academic and Star Achievers. Pages still exist.
    <a href="{{ url('/result') }}" class="sidebar-link flex items-center">
        <span class="nav-icon"><i class="fas fa-poll-h"></i></span>
        <span>Manage Result</span>
    </a>
    --}}

    <a href="{{ route('admin.career-openings.index') }}" class="sidebar-link flex items-center">
        <span class="nav-icon"><i class="fas fa-user-tie"></i></span>
        <span>Career Openings</span>
    </a>

    <div class="mb-1.5 mt-5 px-6">
        <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-400">Submissions &amp; Forms</p>
    </div>

    <a href="{{ url('list/enquiry') }}" class="sidebar-link flex items-center">
        <span class="nav-icon"><i class="fas fa-clipboard-list"></i></span>
        <span>Enquiry Forms</span>
    </a>

    <a href="{{ route('admin.registrations.index') }}" class="sidebar-link flex items-center">
        <span class="nav-icon"><i class="fas fa-user-plus"></i></span>
        <span>Online Registrations</span>
    </a>

    <a href="{{ route('admin.feedback.index') }}" class="sidebar-link flex items-center">
        <span class="nav-icon"><i class="fas fa-comment-dots"></i></span>
        <span>Feedback</span>
    </a>

    <a href="{{ url('career/list') }}" class="sidebar-link flex items-center">
        <span class="nav-icon"><i class="fas fa-briefcase"></i></span>
        <span>Job Applications</span>
    </a>

    <div class="mb-1.5 mt-5 px-6">
        <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-400">Account</p>
    </div>

    <a href="{{ route('admin.password.change') }}" class="sidebar-link flex items-center">
        <span class="nav-icon"><i class="fas fa-shield-halved"></i></span>
        <span>Change Password</span>
    </a>
</nav>
