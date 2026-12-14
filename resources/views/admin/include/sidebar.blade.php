<nav class="mt-6 flex-1 overflow-y-auto">
    <div class="px-4 mb-4">
        <p class="text-xs uppercase text-gray-500 font-medium tracking-wider">Navigation</p>
    </div>

    <a href="{{ route('admin.dashboard') }}" class="sidebar-link flex items-center px-6 py-3 text-dark hover:bg-brand/10 transition">
        <i class="fas fa-chart-line mr-3 text-brand"></i>
        Dashboard
    </a>

    <a href="{{ route('admin.slider.index') }}" class="sidebar-link flex items-center px-6 py-3 text-dark hover:bg-brand/10 transition">
        <i class="fas fa-images mr-3 text-pink-500"></i>
        Manage Slider
    </a>

    <a href="{{ route('admin.notice.index') }}" class="sidebar-link flex items-center px-6 py-3 text-dark hover:bg-brand/10 transition">
        <i class="fas fa-bullhorn mr-3 text-green-500"></i>
        Manage Notices
    </a>

    <a href="{{ route('admin.event.index') }}" class="sidebar-link flex items-center px-6 py-3 text-dark hover:bg-brand/10 transition">
        <i class="fas fa-calendar-day mr-3 text-brand"></i>
        Manage Events
    </a>

    {{-- Hidden for now (2026-12-11): Alumni Show. Pages still exist.
    <a href="{{ route('admin.alumni.index') }}" class="sidebar-link flex items-center px-6 py-3 text-dark hover:bg-brand/10 transition">
        <i class="fas fa-user-graduate mr-3 text-amber-500"></i>
        Manage Alumni Show
    </a>
    --}}

    <a href="{{ route('admin.gallery.index') }}" class="sidebar-link flex items-center px-6 py-3 text-dark hover:bg-brand/10 transition">
        <i class="fas fa-photo-video mr-3 text-purple-500"></i>
        Manage Gallery
    </a>

    {{-- Hidden for now (2026-12-11): Result, Download Section, Transfer Certificate, Educators, Academic and Star Achievers. Pages still exist.
    <a href="{{ url('/result') }}" class="sidebar-link flex items-center px-6 py-3 text-dark hover:bg-brand/10 transition">
        <i class="fas fa-poll-h mr-3 text-emerald-500"></i>
        Manage Result
    </a>

    <a href="{{ route('admin.get-publication.index') }}" class="sidebar-link flex items-center px-6 py-3 text-dark hover:bg-brand/10 transition">
        <i class="fas fa-download mr-3 text-brand"></i>
        Manage Download Section
    </a>

    <a href="{{ url('student/transfer') }}" class="sidebar-link flex items-center px-6 py-3 text-dark hover:bg-brand/10 transition">
        <i class="fas fa-file-signature mr-3 text-red-500"></i>
        Manage Transfer Certificate
    </a>

    <a href="{{ url('/teachers/list') }}" class="sidebar-link flex items-center px-6 py-3 text-dark hover:bg-brand/10 transition">
        <i class="fas fa-chalkboard-teacher mr-3 text-teal-500"></i>
        Manage Our Educators
    </a>

    <a href="{{ route('admin.achievers.index', ['type' => 'academic']) }}" class="sidebar-link flex items-center px-6 py-3 text-dark hover:bg-brand/10 transition">
        <i class="fas fa-award mr-3 text-orange-500"></i>
        Manage Academic Achiever
    </a>

    <a href="{{ route('admin.achievers.index', ['type' => 'star']) }}" class="sidebar-link flex items-center px-6 py-3 text-dark hover:bg-brand/10 transition">
        <i class="fas fa-star mr-3 text-yellow-500"></i>
        Manage Star Achiever
    </a>
    --}}

    <a href="{{ route('admin.career-openings.index') }}" class="sidebar-link flex items-center px-6 py-3 text-dark hover:bg-brand/10 transition">
        <i class="fas fa-user-tie mr-3 text-brand"></i>
        Manage Career Openings
    </a>

    <div class="px-4 mb-4 mt-6">
        <p class="text-xs uppercase text-gray-500 font-medium tracking-wider">All Forms</p>
    </div>

    {{-- Hidden for now (2026-12-11), page still exists:
    <a href="#" class="sidebar-link flex items-center px-6 py-3 text-dark hover:bg-brand/10 transition">
        <i class="fas fa-user-edit mr-3 text-fuchsia-500"></i>
        Alumni Request
    </a>
    --}}

    <a href="{{ url('list/enquiry') }}" class="sidebar-link flex items-center px-6 py-3 text-dark hover:bg-brand/10 transition">
        <i class="fas fa-clipboard-list mr-3 text-yellow-500"></i>
        Enquiry Forms
    </a>

    <a href="{{ route('admin.registrations.index') }}" class="sidebar-link flex items-center px-6 py-3 text-dark hover:bg-brand/10 transition">
        <i class="fas fa-user-plus mr-3 text-green-600"></i>
        Online Registrations
    </a>

    <a href="{{ route('admin.feedback.index') }}" class="sidebar-link flex items-center px-6 py-3 text-dark hover:bg-brand/10 transition">
        <i class="fas fa-comment-dots mr-3 text-brand"></i>
        Feedback
    </a>

    <a href="{{ url('career/list') }}" class="sidebar-link flex items-center px-6 py-3 text-dark hover:bg-brand/10 transition">
        <i class="fas fa-briefcase mr-3 text-lime-600"></i>
        Careers
    </a>

    <a href="{{ route('admin.password.change') }}" class="sidebar-link flex items-center px-6 py-3 text-dark hover:bg-yellow-50 transition">
        <i class="fas fa-cog mr-3 text-gray-600"></i>
        Settings
    </a>
</nav>
