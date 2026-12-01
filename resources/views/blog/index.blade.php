<x-layouts.app
    title="Blog & Cybersecurity Writeups | Benidictus Tri Wibowo"
    description="Artikel, panduan teknis, dan catatan seputar Cybersecurity, Blue Team, Linux Forensics, Homelab Proxmox, dan Laravel."
    :canonical_url="route('blog.index')"
>
    <div class="pt-28 pb-20 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-10">
                <div class="flex items-center space-x-3 font-mono text-xs mb-4">
                    <span class="px-2.5 py-0.5 bg-[#D4AF37] text-[#121212] font-bold">~/blog</span>
                    <span class="text-zinc-500 tracking-wider uppercase">(ARCHIVE_INDEX::{{ $posts->total() }}_ENTRIES)</span>
                </div>

                <h1 class="font-headline text-4xl sm:text-5xl font-bold text-zinc-100 tracking-tight mb-3">
                    Thoughts &amp; Tutorials
                </h1>
                <p class="text-zinc-400 text-sm sm:text-base font-mono mb-8">
                    Sharing my journey in Cybersecurity, Laravel, and everything in between.
                </p>

                <!-- Category Filters -->
                @php
                    $allCategories = ['Tech', 'Tutorial', 'Insight', 'Life', 'Personal', 'Other'];
                @endphp
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('blog.index') }}"
                       class="px-3.5 py-1.5 font-mono text-[11px] font-semibold uppercase tracking-wider border transition-colors {{ !$category ? 'bg-[#D4AF37] text-[#121212] border-[#D4AF37]' : 'bg-[#181818] text-zinc-400 border-white/10 hover:text-zinc-100 hover:border-white/25' }}">
                        All Topics
                    </a>
                    @foreach($allCategories as $cat)
                        <a href="{{ route('blog.index', ['category' => $cat]) }}"
                           class="px-3.5 py-1.5 font-mono text-[11px] font-semibold uppercase tracking-wider border transition-colors {{ $category === $cat ? 'bg-[#D4AF37] text-[#121212] border-[#D4AF37]' : 'bg-[#181818] text-zinc-400 border-white/10 hover:text-zinc-100 hover:border-white/25' }}">
                            {{ $cat }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Featured Post -->
            @if ($posts->isNotEmpty())
                @php
                    $featured = $posts->first();
                    $readMinutes = max(1, (int) ceil(str_word_count(strip_tags((string) $featured->content)) / 200));
                @endphp
                <a href="{{ route('blog.show', $featured->slug) }}" class="group block mb-14">
                    <article class="bg-[#161616] border border-white/10 group-hover:border-[#D4AF37]/50 transition-colors">
                        <!-- Card Top Bar -->
                        <div class="px-5 py-2.5 border-b border-white/[0.06] flex flex-wrap items-center justify-between gap-2 font-mono text-[11px]">
                            <div class="flex items-center space-x-2 text-[#F59E0B]">
                                <span class="w-2 h-2 rounded-full bg-[#E24827]"></span>
                                <span class="uppercase tracking-wider">MOD_FEATURED :: {{ strtoupper($featured->category ?: 'SEC_00') }}</span>
                            </div>
                            <div class="text-zinc-500">
                                {{ $featured->published_at ? $featured->published_at->format('M d, Y') : 'Draft' }}
                                <span class="mx-1.5">•</span>
                                {{ $featured->user->name ?? 'Benidictus Tri Wibowo' }}
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="grid grid-cols-1 lg:grid-cols-12">
                            <!-- Left Content -->
                            <div class="lg:col-span-7 p-6 sm:p-8 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center space-x-2 font-mono text-[10px] uppercase tracking-wider mb-5">
                                        <span class="px-2 py-0.5 bg-[#D4AF37] text-[#121212] font-bold">Featured</span>
                                        <span class="px-2 py-0.5 border border-[#D4AF37]/40 text-[#D4AF37]">{{ $featured->category }}</span>
                                    </div>

                                    <h2 class="font-headline text-2xl sm:text-3xl font-bold text-zinc-100 leading-snug mb-4 group-hover:text-[#D4AF37] transition-colors">
                                        {{ $featured->title }}
                                    </h2>

                                    <p class="text-zinc-400 text-sm sm:text-base leading-relaxed mb-8 line-clamp-3">
                                        {{ $featured->excerpt ?? Str::limit(strip_tags(Str::markdown($featured->content)), 220) }}
                                    </p>
                                </div>

                                <div class="flex items-center justify-between pt-4 border-t border-white/[0.06] font-mono text-xs">
                                    <span class="inline-flex items-center text-[#D4AF37] font-semibold">
                                        <span>Read Full Article</span>
                                        <i data-lucide="arrow-right" class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform"></i>
                                    </span>
                                    <span class="text-zinc-500">{{ $readMinutes }} MIN READ</span>
                                </div>
                            </div>

                            <!-- Right Image -->
                            <div class="lg:col-span-5 relative min-h-[240px] lg:min-h-full bg-[#121212] border-t lg:border-t-0 lg:border-l border-white/[0.06] overflow-hidden">
                                @if ($featured->featured_image)
                                    <img src="{{ $featured->featured_image }}" alt="{{ $featured->title }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                @else
                                    <div class="w-full h-full min-h-[240px] flex items-center justify-center bg-[#121212]">
                                        <i data-lucide="shield-check" class="w-14 h-14 text-[#D4AF37]/30"></i>
                                    </div>
                                @endif
                                <div class="absolute inset-x-0 bottom-0 px-4 py-2.5 bg-[#121212]/85 backdrop-blur-sm border-t border-white/10 flex items-center justify-between font-mono text-[10px] uppercase tracking-wider">
                                    <span class="text-[#D4AF37]">{{ strtoupper(Str::slug($featured->category ?: 'security', '_')) }}</span>
                                    <span class="text-zinc-400">UID:0 // ARCHIVE</span>
                                </div>
                            </div>
                        </div>
                    </article>
                </a>
            @endif

            <!-- All Articles -->
            @if ($posts->count() > 1)
                <div class="flex items-center justify-between mb-6 pb-3 border-b border-white/[0.06]">
                    <h2 class="font-headline text-xl sm:text-2xl font-bold text-zinc-100 flex items-center space-x-3">
                        <span class="font-mono text-sm text-[#D4AF37]">02 //</span>
                        <span>All Articles</span>
                    </h2>
                    <span class="font-mono text-[11px] text-zinc-500 uppercase tracking-wider hidden sm:inline">
                        SORT: CHRONOLOGICAL_DESC
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
                    @foreach ($posts->skip(1) as $post)
                        <a href="{{ route('blog.show', $post->slug) }}" class="group block">
                            <article class="h-full bg-[#161616] border border-white/10 group-hover:border-[#D4AF37]/45 transition-colors flex flex-col justify-between">
                                <div>
                                    <!-- Top Meta -->
                                    <div class="px-5 py-2.5 border-b border-white/[0.06] flex items-center justify-between font-mono text-[11px]">
                                        <span class="text-zinc-500">
                                            ART_{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }} // {{ $post->published_at ? $post->published_at->format('M d, Y') : 'Draft' }}
                                        </span>
                                        <span class="px-2 py-0.5 border border-[#D4AF37]/30 text-[#D4AF37] text-[10px] uppercase tracking-wider">
                                            {{ $post->category }}
                                        </span>
                                    </div>

                                    <!-- Title & Excerpt -->
                                    <div class="p-6">
                                        <h3 class="font-headline text-lg sm:text-xl font-bold text-zinc-100 mb-3 leading-snug group-hover:text-[#D4AF37] transition-colors line-clamp-2">
                                            {{ $post->title }}
                                        </h3>
                                        <p class="text-zinc-400 text-sm leading-relaxed line-clamp-3">
                                            {{ $post->excerpt ?? Str::limit(strip_tags(Str::markdown($post->content)), 150) }}
                                        </p>
                                    </div>
                                </div>

                                <div class="px-6 pb-5 font-mono text-xs text-[#D4AF37] inline-flex items-center">
                                    <span>Read More</span>
                                    <i data-lucide="arrow-right" class="w-3.5 h-3.5 ml-1.5 group-hover:translate-x-1 transition-transform"></i>
                                </div>
                            </article>
                        </a>
                    @endforeach
                </div>
            @endif

            <!-- Empty State -->
            @if ($posts->isEmpty())
                <div class="bg-[#161616] border border-white/10 text-center py-20 px-6">
                    <div class="w-16 h-16 mx-auto mb-6 bg-[#1E1E1E] border border-white/10 flex items-center justify-center">
                        <i data-lucide="pen-tool" class="w-8 h-8 text-[#D4AF37]"></i>
                    </div>
                    <h3 class="font-headline text-2xl font-bold text-zinc-100 mb-2">No posts yet</h3>
                    <p class="text-zinc-400 font-mono text-sm max-w-md mx-auto">Articles on cybersecurity, development, and tech are coming soon.</p>
                </div>
            @endif

            <!-- Pagination -->
            @if ($posts->hasPages())
                <div class="bg-[#161616] border border-white/10 px-5 py-3.5 flex flex-col sm:flex-row items-center justify-between gap-4 font-mono text-xs">
                    <div class="text-zinc-400">
                        Showing {{ $posts->firstItem() }} to {{ $posts->lastItem() }} of {{ $posts->total() }} results
                    </div>

                    <div class="flex items-center space-x-1.5">
                        @if ($posts->onFirstPage())
                            <span class="px-3 py-1.5 border border-white/10 text-zinc-600 cursor-not-allowed">« Previous</span>
                        @else
                            <a href="{{ $posts->previousPageUrl() }}" class="px-3 py-1.5 border border-white/10 bg-[#1E1E1E] text-zinc-300 hover:border-[#D4AF37]/50 hover:text-zinc-100 transition-colors">« Previous</a>
                        @endif

                        @foreach ($posts->getUrlRange(max(1, $posts->currentPage() - 2), min($posts->lastPage(), $posts->currentPage() + 2)) as $page => $url)
                            @if ($page == $posts->currentPage())
                                <span class="px-3 py-1.5 bg-[#D4AF37] text-[#121212] font-bold border border-[#D4AF37]">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="px-3 py-1.5 border border-white/10 bg-[#1E1E1E] text-zinc-400 hover:border-[#D4AF37]/50 hover:text-zinc-100 transition-colors">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if ($posts->hasMorePages())
                            <a href="{{ $posts->nextPageUrl() }}" class="px-3 py-1.5 border border-white/10 bg-[#1E1E1E] text-zinc-300 hover:border-[#D4AF37]/50 hover:text-zinc-100 transition-colors">Next »</a>
                        @else
                            <span class="px-3 py-1.5 border border-white/10 text-zinc-600 cursor-not-allowed">Next »</span>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
