
@php
    $projects = [
        [
            'number' => '01',
            'title' => 'Personal Portfolio',
            'description' => 'A responsive personal portfolio website showcasing my background, technical skills and development projects.',
            'technologies' => ['Laravel', 'PHP', 'Tailwind CSS'],
            'github' => 'https://github.com/yourusername/portfolio',
            'demo' => '#',
            'symbol' => '</>',
            'gradient' => 'from-cyan-500/20 to-blue-600/20',
        ],
        [
            'number' => '02',
            'title' => 'Task Management System',
            'description' => 'A web application designed to help users organise tasks, manage priorities and track their daily activities.',
            'technologies' => ['PHP', 'MySQL', 'JavaScript'],
            'github' => 'https://github.com/yourusername/task-manager',
            'demo' => '#',
            'symbol' => '✓',
            'gradient' => 'from-violet-500/20 to-indigo-600/20',
        ],
        [
            'number' => '03',
            'title' => 'E-Commerce Website',
            'description' => 'An online shopping platform concept featuring product listings, product details and a shopping cart.',
            'technologies' => ['Laravel', 'MySQL', 'Tailwind CSS'],
            'github' => 'https://github.com/yourusername/ecommerce',
            'demo' => '#',
            'symbol' => '🛒',
            'gradient' => 'from-emerald-500/20 to-teal-600/20',
        ],
    ];
@endphp

<section id="projects" class="bg-slate-900 px-6 py-24 text-white lg:px-12">

    <div class="mx-auto max-w-7xl">

        <!-- Section Heading -->
        <div class="mb-16 text-center">

            <p class="mb-3 text-sm font-semibold uppercase tracking-[0.3em] text-cyan-400">
                My recent work
            </p>

            <h2 class="text-3xl font-bold sm:text-4xl">
                Featured <span class="text-cyan-400">Projects</span>
            </h2>

            <p class="mx-auto mt-4 max-w-2xl leading-7 text-slate-400">
                Here are some projects that demonstrate my development
                skills, creativity and interest in building practical
                software solutions.
            </p>

            <div class="mx-auto mt-5 h-1 w-20 rounded-full bg-cyan-400"></div>

        </div>

        <!-- Projects Grid -->
        <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">

            @foreach($projects as $project)

                <div class="group overflow-hidden rounded-2xl border
                            border-slate-800 bg-slate-950 transition
                            duration-300 hover:-translate-y-2
                            hover:border-cyan-400/50">

                    <!-- Project Preview -->
                    <div class="relative flex h-52 items-center
                                justify-center overflow-hidden
                                bg-gradient-to-br {{ $project['gradient'] }}">

                        <span class="text-7xl font-bold text-cyan-400/80
                                     transition duration-300
                                     group-hover:scale-110">
                            {{ $project['symbol'] }}
                        </span>

                        <span class="absolute right-5 top-5 rounded-full
                                     border border-white/10 bg-slate-950/70
                                     px-3 py-1 text-xs text-slate-300">
                            {{ $project['number'] }}
                        </span>

                    </div>

                    <!-- Project Information -->
                    <div class="space-y-5 p-6">

                        <div>
                            <h3 class="text-xl font-bold transition
                                       group-hover:text-cyan-400">
                                {{ $project['title'] }}
                            </h3>

                            <p class="mt-3 text-sm leading-7 text-slate-400">
                                {{ $project['description'] }}
                            </p>
                        </div>

                        <!-- Technologies -->
                        <div class="flex flex-wrap gap-2">

                            @foreach($project['technologies'] as $technology)

                                <span class="rounded-full border
                                             border-cyan-400/20
                                             bg-cyan-400/10 px-3 py-1
                                             text-xs font-medium
                                             text-cyan-400">
                                    {{ $technology }}
                                </span>

                            @endforeach

                        </div>

                        <!-- Project Links -->
                        <div class="flex items-center gap-5 border-t
                                    border-slate-800 pt-5">

                            <a href="{{ $project['github'] }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="text-sm font-semibold text-white
                                      transition hover:text-cyan-400">
                                GitHub →
                            </a>

                            <a href="{{ $project['demo'] }}"
                               class="text-sm font-semibold text-cyan-400
                                      transition hover:text-cyan-300">
                                Live Demo →
                            </a>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

        <!-- More Projects Button -->
        <div class="mt-14 text-center">

            <a href="https://github.com/yourusername"
               target="_blank"
               rel="noopener noreferrer"
               class="inline-block rounded-lg border border-cyan-400
                      px-7 py-3 font-semibold text-cyan-400
                      transition hover:bg-cyan-400
                      hover:text-slate-950">
                View More on GitHub
            </a>

        </div>

    </div>

</section>
