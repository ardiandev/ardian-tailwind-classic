<?php
/**
 * Developer/Terminal Landing - Ardian Tailwind Classic
 *
 * @package ardian-tailwind-classic
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
    <style>
        /* Blinking cursor effect for that terminal feel */
        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0; }
        }
        .animate-blink {
            animation: blink 1s step-end infinite;
        }
    </style>
</head>

<body <?php body_class( 'bg-[#0a0a0a] text-zinc-300 antialiased selection:bg-emerald-500/30 selection:text-emerald-200' ); ?>>

<div class="min-h-screen flex flex-col max-w-5xl mx-auto px-6">

    <header class="py-8 flex justify-between items-center font-mono text-sm border-b border-zinc-800/50">
        <a href="<?php echo esc_url( home_url('/') ); ?>" class="text-zinc-100 hover:text-emerald-400 transition-colors flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
            ardian/ardian-tailwind-classic
        </a>

        <div class="flex gap-6">
            <a href="<?php echo esc_url( home_url('/docs') ); ?>" class="text-zinc-500 hover:text-zinc-100 transition-colors">[ docs ]</a>
            <a href="https://github.com/ardiandev/ardian-tailwind-classic" target="_blank" rel="noopener noreferrer" class="text-zinc-500 hover:text-zinc-100 transition-colors">[ github ]</a>
        </div>
    </header>

    <main class="flex-1 flex flex-col justify-center py-12 md:py-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

            <div class="space-y-6">
                <div class="inline-block px-3 py-1 bg-zinc-900 border border-zinc-800 text-emerald-400 text-xs font-mono rounded">
                    v1.0.0
                </div>

                <h1 class="text-4xl md:text-5xl font-bold text-white tracking-tight leading-tight">
                    Classic WordPress. <br />
                    Modern Workflow.
                </h1>

                <p class="text-zinc-400 leading-relaxed max-w-md">
                    A no-BS starter theme for developers. Write PHP the classic way, style with Tailwind CSS, and let Vite handle the hot-module-reloading magic.
                </p>

                <div class="pt-4 flex items-center gap-4 font-mono text-sm">
                    <a href="<?php echo esc_url( home_url('/docs') ); ?>"
                       class="px-6 py-3 bg-white text-black font-semibold hover:bg-zinc-200 transition-colors rounded-sm">
                        Get Started
                    </a>
                    <a href="https://github.com/ardiandev/ardian-tailwind-classic" target="_blank"
                       class="px-6 py-3 border border-zinc-700 text-zinc-300 hover:bg-zinc-900 hover:border-zinc-500 transition-colors rounded-sm">
                        Source Code
                    </a>
                </div>
            </div>

            <div class="w-full rounded-lg bg-[#111111] border border-zinc-800 shadow-2xl overflow-hidden font-mono text-sm">
                <div class="flex items-center px-4 py-3 bg-[#181818] border-b border-zinc-800">
                    <div class="flex gap-2">
                        <div class="w-3 h-3 rounded-full bg-red-500/80"></div>
                        <div class="w-3 h-3 rounded-full bg-yellow-500/80"></div>
                        <div class="w-3 h-3 rounded-full bg-green-500/80"></div>
                    </div>
                    <div class="mx-auto text-zinc-500 text-xs">bash - wp-content/themes</div>
                </div>

                <div class="p-6 space-y-4 text-zinc-300 overflow-x-auto">

                    <div class="flex items-start gap-3">
                        <span class="text-emerald-400 select-none mt-0.5">➜</span>
                        <span class="text-cyan-400 select-none mt-0.5">~</span>
                        <div class="flex flex-col">
                            <code>git clone \</code>
                            <code class="pl-4 text-zinc-400">https://github.com/ardiandev/ardian-tailwind-classic.git</code>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <span class="text-emerald-400 select-none mt-0.5">➜</span>
                        <span class="text-cyan-400 select-none mt-0.5">~</span>
                        <div class="flex flex-col">
                            <code>cd ardian-tailwind-classic \</code>
                            <code class="pl-4 text-zinc-400">&& npm install</code>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <span class="text-emerald-400 select-none">➜</span>
                        <span class="text-cyan-400 select-none">~</span>
                        <code>npm run dev</code>
                    </div>

                    <div class="text-zinc-500 pt-2">
                        <div>> vite v5.0.0 ready in 320 ms</div>
                        <div class="text-emerald-400/70 mt-1">➜  Local:   http://localhost:5173/</div>
                        <div class="text-emerald-400/70">➜  Network: use --host to expose</div>
                    </div>

                    <div class="flex items-start gap-3 pt-2">
                        <span class="text-emerald-400 select-none">➜</span>
                        <span class="text-cyan-400 select-none">~</span>
                        <span class="w-2.5 h-5 bg-zinc-400 animate-blink inline-block translate-y-0.5"></span>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <footer class="py-6 border-t border-zinc-800/50 mt-auto font-mono text-xs text-zinc-600 flex flex-col md:flex-row justify-between items-center gap-4">
        <div>
            Built by <a href="https://github.com/ardiandev" class="text-zinc-400 hover:text-emerald-400 transition-colors">@ardiandev</a>
        </div>
        <div class="flex gap-4">
            <span class="hover:text-zinc-400 transition-colors cursor-default">Classic Routing</span>
            <span class="text-zinc-800">/</span>
            <span class="hover:text-zinc-400 transition-colors cursor-default">Tailwind JIT</span>
            <span class="text-zinc-800">/</span>
            <span class="hover:text-zinc-400 transition-colors cursor-default">Vite HMR</span>
        </div>
    </footer>

</div>

<?php wp_footer(); ?>
</body>
</html>
