<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <!--<div class="shrink-0 flex items-center gap-2">-->
                <!--    <a href="{{ route('dashboard') }}">-->
                <!--        <img src="{{ asset('images/logo-01.png') }}" class="block h-10 w-auto" alt="Logo">-->
                <!--    </a>-->
                <!--    <p class="text-bold ">Pusat Tuisyen Akademik Terbilang</p>-->
                <!--</div>-->

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="font-black uppercase text-[10px] tracking-widest text-indigo-600">
                        {{ __('Portal Utama') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-4 py-2 bg-slate-50 border border-transparent text-sm leading-4 font-black rounded-xl text-slate-600 hover:text-indigo-600 focus:outline-none transition ease-in-out duration-150">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-user-circle text-lg"></i>
                                <span class="hidden md:inline">{{ Auth::user()->name }}</span>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- User Profile Icon (Mobile) -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-2xl text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 focus:outline-none transition duration-150 ease-in-out">
                    <i class="fa-solid fa-circle-user text-2xl"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-slate-50 bg-white">
        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1">
            <div class="px-6 mb-4">
                <div class="font-black text-lg text-slate-800 tracking-tight leading-none">{{ Auth::user()->name }}</div>
                <div class="font-bold text-[10px] text-indigo-500 uppercase tracking-widest mt-1">{{ Auth::user()->email }}</div>
            </div>

            <div class="space-y-1 px-4 pb-4">
                <x-responsive-nav-link :href="route('profile.edit')" class="rounded-2xl border-none font-bold text-slate-600 hover:bg-indigo-50 hover:text-indigo-600">
                    <i class="fa-solid fa-user-gear mr-2"></i> {{ __('Profil Saya') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();"
                            class="rounded-2xl border-none font-bold text-rose-600 hover:bg-rose-50">
                        <i class="fa-solid fa-right-from-bracket mr-2"></i> {{ __('Log Keluar') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
