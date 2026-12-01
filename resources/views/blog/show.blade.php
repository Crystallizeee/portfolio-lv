<x-layouts.app 
    :title="$post->seo?->title ?: $post->title" 
    :description="$post->seo?->description ?: ($post->excerpt ?: Str::limit(strip_tags(Str::markdown($post->content)), 160))"
    :keywords="$post->seo?->keywords ?: null"
    :og_image="$post->seo?->og_image ?: ($post->featured_image ?: route('og-image', ['type' => 'post', 'slug' => $post->slug]))"
    :canonical_url="$post->seo?->canonical_url ?: route('blog.show', $post->slug)"
    og_type="article"
>
    @if($post->seo?->schema_markup)
        @push('structured-data')
            {!! $post->seo->getJsonLd() !!}
        @endpush
    @else
        @include('partials.jsonld-blogposting', ['post' => $post])
    @endif

    <!-- Progress Bar -->
    <div x-data="{ width: '0%' }" x-on:scroll.window="width = ((window.scrollY) / (document.body.scrollHeight - window.innerHeight) * 100) + '%'" class="fixed top-0 left-0 h-1 bg-[#D4AF37] z-[60]" :style="`width: ${width}`"></div>

    @php
        $readMinutes = max(1, (int) ceil(str_word_count(strip_tags((string) $post->content)) / 200));
    @endphp

    <article class="pt-28 pb-24 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Top Navigation & Doc Telemetry Bar -->
            <div class="flex flex-wrap items-center justify-between gap-3 mb-8 pb-4 border-b border-white/[0.06]">
                <a href="{{ route('blog.index') }}"
                   class="inline-flex items-center space-x-2 px-3.5 py-1.5 bg-[#161616] border border-white/10 hover:border-[#D4AF37]/50 text-zinc-300 hover:text-zinc-100 font-mono text-xs transition-colors">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5" aria-hidden="true"></i>
                    <span>Back to Blog</span>
                </a>

                <div class="flex items-center space-x-2.5 font-mono text-[11px]">
                    <span class="px-2.5 py-1 bg-[#161616] border border-white/10 text-zinc-400">
                        DOC_ID :: SEC_WRITEUP_{{ str_pad((string) $post->id, 2, '0', STR_PAD_LEFT) }}
                    </span>
                    <span class="px-2.5 py-1 bg-[#161616] border border-[#D4AF37]/40 text-[#D4AF37] inline-flex items-center space-x-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#D4AF37]"></span>
                        <span>VERIFIED_TECHNICAL_BRIEF</span>
                    </span>
                </div>
            </div>

            <!-- Article Header -->
            <header class="mb-10">
                <div class="flex flex-wrap items-center gap-3 text-xs font-mono text-zinc-400 mb-4">
                    <div class="flex items-center space-x-1.5">
                        <i data-lucide="calendar" class="w-3.5 h-3.5 text-[#D4AF37]"></i>
                        <span>{{ $post->published_at ? $post->published_at->format('M d, Y') : 'Draft' }}</span>
                    </div>
                    <span class="text-zinc-600">•</span>
                    <div class="flex items-center space-x-1.5">
                        <i data-lucide="user" class="w-3.5 h-3.5 text-[#D4AF37]"></i>
                        <span>{{ $post->user->name ?? 'Benidictus Tri Wibowo' }}</span>
                    </div>
                    <span class="px-2 py-0.5 border border-[#D4AF37]/40 text-[#D4AF37] text-[10px] font-bold uppercase tracking-wider">
                        {{ $post->category }}
                    </span>
                </div>

                <h1 class="font-headline text-3xl sm:text-4xl lg:text-[2.75rem] font-bold text-zinc-100 leading-tight max-w-4xl mb-8">
                    {{ $post->title }}
                </h1>

                @if ($post->featured_image)
                    <div class="border border-white/10 bg-[#161616] overflow-hidden mb-10 max-w-4xl">
                        <img src="{{ $post->featured_image }}" alt="{{ $post->title }}" class="w-full h-auto max-h-[460px] object-cover" loading="lazy" decoding="async">
                    </div>
                @endif
            </header>

            <!-- Custom Article Styles -->
            <style>
                align-left { text-align: left; display: block; }
                align-center { text-align: center; display: block; }
                align-right { text-align: right; display: block; }
                align-justify { text-align: justify; display: block; }
                .prose align-center figure, .prose align-center img { margin-left: auto !important; margin-right: auto !important; }
                .prose align-right figure, .prose align-right img { margin-left: auto !important; margin-right: 0 !important; }
                .prose align-center figcaption { text-align: center; }
                .prose align-right figcaption { text-align: right; }

                #article-body { counter-reset: h2counter; }
                #article-body h2 {
                    counter-increment: h2counter;
                    display: flex;
                    align-items: center;
                    gap: 0.75rem;
                    font-family: var(--font-headline);
                    border-bottom: 1px solid rgba(255, 255, 255, 0.06);
                    padding-bottom: 0.5rem;
                }
                #article-body h2::before {
                    content: "0" counter(h2counter);
                    font-family: var(--font-mono);
                    font-size: 0.7rem;
                    font-weight: 700;
                    color: #D4AF37;
                    border: 1px solid rgba(212, 175, 55, 0.45);
                    background: rgba(212, 175, 55, 0.08);
                    padding: 0.15rem 0.45rem;
                    flex-shrink: 0;
                }
            </style>

            <!-- 2-Column Main Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                <!-- Left: Article Body + Actions + Comments -->
                <div class="lg:col-span-8 min-w-0">
                    <div id="article-body"
                         class="prose prose-invert prose-lg max-w-none break-words prose-headings:text-zinc-100 prose-p:text-zinc-300 prose-p:leading-relaxed prose-strong:text-zinc-100 prose-a:text-[#D4AF37] prose-a:no-underline hover:prose-a:underline prose-code:text-[#D4AF37] prose-code:bg-[#1E1E1E] prose-code:border prose-code:border-white/10 prose-code:px-1.5 prose-code:py-0.5 prose-code:rounded-none prose-pre:bg-[#0B0B0B] prose-pre:border prose-pre:border-white/10 prose-pre:rounded-none prose-blockquote:border-l-[#D4AF37] prose-blockquote:bg-[#161616] prose-blockquote:py-2 prose-blockquote:px-6 prose-img:border prose-img:border-white/10">
                        {!! Purifier::clean($post->content) !!}
                    </div>

                    <!-- Footer Actions -->
                    <footer class="mt-12 pt-6 border-t border-white/[0.06] flex flex-wrap items-center justify-between gap-4">
                        <a href="{{ route('blog.index') }}"
                           class="inline-flex items-center space-x-2 px-4 py-2 bg-[#161616] border border-white/10 hover:border-[#D4AF37]/50 text-zinc-300 hover:text-zinc-100 font-mono text-xs transition-colors">
                            <i data-lucide="arrow-left" class="w-3.5 h-3.5" aria-hidden="true"></i>
                            <span>Back to Blog</span>
                        </a>

                        <div class="flex items-center space-x-3">
                            @livewire('post-like-button', ['post' => $post])

                            <div x-data="{ copied: false }">
                                <button
                                    @click="
                                        navigator.clipboard.writeText(window.location.href);
                                        copied = true;
                                        setTimeout(() => copied = false, 2000);
                                    "
                                    class="w-9 h-9 bg-[#161616] border border-white/10 hover:border-[#D4AF37]/50 flex items-center justify-center text-zinc-400 hover:text-[#D4AF37] transition-colors"
                                    title="Copy Link"
                                    aria-label="Copy Link">
                                    <div x-show="!copied"><i data-lucide="link" class="w-4 h-4" aria-hidden="true"></i></div>
                                    <div x-cloak x-show="copied"><i data-lucide="check" class="w-4 h-4 text-[#D4AF37]" aria-hidden="true"></i></div>
                                </button>
                            </div>
                        </div>
                    </footer>

                    <!-- Comments Section -->
                    <div class="mt-10 bg-[#161616] border border-white/10 p-6 sm:p-8">
                        @livewire('post-comments', ['post' => $post])
                    </div>
                </div>

                <!-- Right: Sticky Telemetry & Sections Sidebar -->
                <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-24">
                    <!-- Target Telemetry -->
                    <div class="bg-[#161616] border border-white/10">
                        <div class="px-4 py-2.5 border-b border-white/[0.06] flex items-center justify-between font-mono text-[11px]">
                            <span class="text-[#D4AF37] uppercase tracking-wider">TARGET_TELEMETRY</span>
                            <span class="w-1.5 h-1.5 rounded-full bg-[#D4AF37]"></span>
                        </div>
                        <div class="p-4 space-y-2.5 font-mono text-xs">
                            <div class="flex items-center justify-between py-1 border-b border-white/[0.04]">
                                <span class="text-zinc-500">READ_TIME</span>
                                <span class="text-zinc-200">{{ $readMinutes }} MIN</span>
                            </div>
                            <div class="flex items-center justify-between py-1 border-b border-white/[0.04]">
                                <span class="text-zinc-500">CATEGORY</span>
                                <span class="text-[#D4AF37] uppercase">{{ $post->category ?: 'TECH' }}</span>
                            </div>
                            <div class="flex items-center justify-between py-1 border-b border-white/[0.04]">
                                <span class="text-zinc-500">PUBLISHED</span>
                                <span class="text-zinc-200">{{ $post->published_at ? $post->published_at->format('Y-m-d') : 'DRAFT' }}</span>
                            </div>
                            <div class="flex items-center justify-between py-1">
                                <span class="text-zinc-500">AUTHOR</span>
                                <span class="text-zinc-200 truncate max-w-[160px]">{{ $post->user->name ?? 'Benidictus' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Article Sections (Auto-generated TOC) -->
                    <div class="bg-[#161616] border border-white/10"
                         x-data="{
                            sections: [],
                            activeId: '',
                            init() {
                                const headings = document.querySelectorAll('#article-body h2');
                                this.sections = Array.from(headings).map((el, i) => {
                                    if (!el.id) el.id = 'section-' + (i + 1);
                                    return { id: el.id, text: el.textContent.trim(), num: String(i + 1).padStart(2, '0') };
                                });
                                if (this.sections.length) this.activeId = this.sections[0].id;
                            }
                         }"
                         x-show="sections.length > 0">
                        <div class="px-4 py-2.5 border-b border-white/[0.06] font-mono text-[11px] text-zinc-400 uppercase tracking-wider">
                            ARTICLE_SECTIONS
                        </div>
                        <nav class="p-3 space-y-1 font-mono text-xs">
                            <template x-for="sec in sections" :key="sec.id">
                                <a :href="'#' + sec.id"
                                   @click="activeId = sec.id"
                                   :class="activeId === sec.id ? 'bg-[#1E1E1E] border-l-2 border-[#D4AF37] text-zinc-100' : 'text-zinc-400 hover:text-zinc-200 hover:bg-white/[0.03] border-l-2 border-transparent'"
                                   class="block px-3 py-2 transition-colors truncate">
                                    <span class="text-[#D4AF37] mr-1.5" x-text="sec.num + '.'"></span>
                                    <span x-text="sec.text"></span>
                                </a>
                            </template>
                        </nav>
                    </div>
                </aside>
            </div>
        </div>
    </article>
</x-layouts.app>
