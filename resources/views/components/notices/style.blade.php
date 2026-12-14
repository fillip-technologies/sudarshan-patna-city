{{--
    Shared bits for the Notices pages: page banner + text styles for notice content written in the
    admin's rich text editor (paragraphs, lists, headings, links, tables).
    Usage: <x-notices.style title="Notices" />
--}}
@props(['title' => 'Notices'])

<style>
    .notice-content p { margin: 0 0 1rem; }
    .notice-content h1, .notice-content h2, .notice-content h3, .notice-content h4 { margin: 1.5rem 0 .75rem; font-weight: 700; color: #0f172a; line-height: 1.3; }
    .notice-content h1 { font-size: 1.6rem; } .notice-content h2 { font-size: 1.4rem; } .notice-content h3 { font-size: 1.2rem; }
    .notice-content ul, .notice-content ol { margin: 0 0 1rem 1.4rem; }
    .notice-content ul { list-style: disc; } .notice-content ol { list-style: decimal; }
    .notice-content li { margin-bottom: .35rem; }
    .notice-content a { color: var(--brand); text-decoration: underline; }
    .notice-content strong { color: #0f172a; }
    .notice-content blockquote { border-left: 4px solid #facc15; padding: .5rem 1rem; margin: 0 0 1rem; background: #F5F8FD; }
    .notice-content table { width: 100%; border-collapse: collapse; margin: 0 0 1rem; font-size: .95rem; }
    .notice-content th, .notice-content td { border: 1px solid #e2e8f0; padding: .5rem .75rem; text-align: left; }
    .notice-content th { background: var(--brand); color: #fff; }
    .notice-content img { max-width: 100%; height: auto; border-radius: .5rem; }
</style>

{{-- Banner --}}
<section class="relative w-full overflow-hidden bg-brand py-10 md:py-14">
    <div class="pointer-events-none absolute inset-0 opacity-[0.08]"
        style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 20px 20px;"></div>
    <i class="fas fa-bullhorn pointer-events-none absolute -right-6 top-1/2 -translate-y-1/2 text-[9rem] text-white/5 md:right-10"></i>
    <div class="relative mx-auto max-w-6xl px-4 sm:px-6">
        <h1 class="border-l-4 border-yellow-400 pl-4 text-3xl font-bold leading-tight text-white md:text-5xl">{{ $title }}</h1>
    </div>
    <span class="absolute inset-x-0 bottom-0 h-1.5 bg-yellow-400"></span>
</section>
