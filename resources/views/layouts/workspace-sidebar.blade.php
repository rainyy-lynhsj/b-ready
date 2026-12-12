<!-- Off-canvas mobile menu -->
<div x-show="sidebarOpen"
     class="relative z-50 lg:hidden"
     role="dialog"
     aria-modal="true"
     style="display: none;">

    <div x-show="sidebarOpen"
         x-transition:enter="transition-opacity ease-linear duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm"
         @click="sidebarOpen = false">
    </div>

    <div class="fixed inset-0 flex">

        <div x-show="sidebarOpen"
             x-transition:enter="transition ease-in-out duration-300 transform"
             x-transition:enter-start="-translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in-out duration-300 transform"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="-translate-x-full"
             class="relative mr-16 flex w-full max-w-xs flex-1">

            <div class="absolute left-full top-0 flex w-16 justify-center pt-5">
                <button type="button"
                        class="-m-2.5 p-2.5 text-white"
                        @click="sidebarOpen = false">

                    <span class="sr-only">Close sidebar</span>

                    <svg class="h-6 w-6"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke-width="1.5"
                         stroke="currentColor">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Sidebar component for mobile -->
            <div class="flex grow flex-col gap-y-5 overflow-y-auto bg-white px-6 pb-4">

                <div class="flex h-24 shrink-0 items-center justify-center border-b border-slate-100">
                    <x-application-logo class="h-20 w-auto shrink-0" />
                </div>

                <nav aria-label="Workspace navigation" class="flex flex-1 flex-col">
                    <ul role="list" class="flex flex-1 flex-col gap-y-7">
                        <li>
                            <ul role="list" class="-mx-2 space-y-1">
                                @include($navView, ['sidebarInstance' => 'mobile'])
                            </ul>
                        </li>
                    </ul>
                </nav>

            </div>
        </div>
    </div>
</div>

<!-- Static Desktop Sidebar -->
<aside class="hidden lg:fixed lg:inset-y-0 lg:z-40 lg:flex lg:w-72 lg:flex-col border-r border-slate-200/80 bg-white">

    <div class="flex grow flex-col gap-y-5 overflow-y-auto px-6 pb-4">

        <!-- Branding -->
        <div class="flex h-28 shrink-0 items-center justify-center border-b border-slate-100">
            <a href="{{ route($dashboardRoute) }}"
               class="flex w-full items-center justify-center">
                <x-application-logo class="h-24 w-auto shrink-0" />
            </a>
        </div>

        <!-- Navigation List -->
        <nav aria-label="Workspace navigation" class="flex flex-1 flex-col pt-2">
            <ul role="list" class="flex flex-1 flex-col gap-y-7">
                <li>
                    <ul role="list" class="-mx-2 space-y-1.5">
                        @include($navView, ['sidebarInstance' => 'desktop'])
                    </ul>
                </li>
            </ul>
        </nav>

    </div>
</aside>
