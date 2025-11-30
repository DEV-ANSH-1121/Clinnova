<header class="kt-header fixed top-0 z-10 start-0 end-0 flex items-stretch shrink-0 bg-background" data-kt-sticky="true"
    data-kt-sticky-class="border-b border-border" data-kt-sticky-name="header" id="header">
    <!-- Container -->
    <div class="kt-container-fixed flex items-stretch lg:gap-4 relative" id="headerContainer">
        <!-- Mobile Logo -->
        <div class="flex gap-2.5 lg:hidden items-center -ms-1">
            <a class="shrink-0" href="{{ route('admin.dashboard') }}" wire:navigate>
                <span class="text-lg font-bold text-primary">{{ config('app.name') }}</span>
            </a>
            <div class="flex items-center">
                <button class="kt-btn kt-btn-icon kt-btn-ghost" data-kt-drawer-toggle="#sidebar">
                    <i class="ki-filled ki-menu"> </i>
                </button>
            </div>
        </div>
        <!-- End of Mobile Logo -->

        <!-- Topbar -->
        <div class="flex items-center gap-2.5 ms-auto">
            <!-- Language Toggle -->
            {{-- <livewire:common.language-toggle /> --}}

            <!-- User -->
            <div class="shrink-0" data-kt-dropdown="true" data-kt-dropdown-offset="10px, 10px"
                data-kt-dropdown-offset-rtl="-20px, 10px" data-kt-dropdown-placement="bottom-end"
                data-kt-dropdown-placement-rtl="bottom-start" data-kt-dropdown-trigger="click">
                <div class="cursor-pointer shrink-0" data-kt-dropdown-toggle="true">
                    @if (auth()->user()->profile_image)
                        <img alt="" class="size-9 rounded-full border-2 border-green-500 shrink-0"
                            src="{{ asset('storage/' . auth()->user()->profile_image) }}" />
                    @else
                        <div
                            class="size-9 rounded-full border-2 border-green-500 shrink-0 bg-primary flex items-center justify-center text-white font-semibold">
                            {{ auth()->user()->initials() }}
                        </div>
                    @endif
                </div>
                <div class="kt-dropdown-menu w-[250px]" data-kt-dropdown-menu="true">
                    <div class="flex items-center justify-between px-2.5 py-1.5 gap-1.5">
                        <div class="flex items-center gap-2">
                            @if (auth()->user()->profile_image)
                                <img alt="" class="size-9 shrink-0 rounded-full border-2 border-green-500"
                                    src="{{ asset('storage/' . auth()->user()->profile_image) }}" />
                            @else
                                <div
                                    class="size-9 rounded-full border-2 border-green-500 shrink-0 bg-primary flex items-center justify-center text-white font-semibold">
                                    {{ auth()->user()->initials() }}
                                </div>
                            @endif
                            <div class="flex flex-col gap-1.5">
                                <span class="text-sm text-foreground font-semibold leading-none">
                                    {{ auth()->user()->localized_name }}
                                </span>
                                <a class="text-xs text-secondary-foreground hover:text-primary font-medium leading-none"
                                    href="#">
                                    {{ auth()->user()->email }}
                                </a>
                            </div>
                        </div>
                        <span class="kt-badge kt-badge-sm kt-badge-primary kt-badge-outline">
                            {{ ucfirst(auth()->user()->roles->first()->name ?? 'User') }}
                        </span>
                    </div>
                    <ul class="kt-dropdown-menu-sub">
                        <li>
                            <div class="kt-dropdown-menu-separator"></div>
                        </li>
                        <li>
                            <a class="kt-dropdown-menu-link" href="{{ route('admin.settings') }}" wire:navigate>
                                <i class="ki-filled ki-profile-circle"> </i>
                                {{ __('common.profile') }}
                            </a>
                        </li>
                        <li>
                            <div class="kt-dropdown-menu-separator"></div>
                        </li>
                    </ul>
                    <div class="px-2.5 pt-1.5 mb-2.5 flex flex-col gap-3.5">
                        <div class="flex items-center gap-2 justify-between">
                            <span class="flex items-center gap-2">
                                <i class="ki-filled ki-moon text-base text-muted-foreground"> </i>
                                <span class="font-medium text-2sm"> {{ __('Dark Mode') }} </span>
                            </span>
                            <input class="kt-switch" data-kt-theme-switch-state="dark"
                                data-kt-theme-switch-toggle="true" name="check" type="checkbox" value="1" />
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="kt-btn kt-btn-outline justify-center w-full">
                                {{ __('common.logout') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <!-- End of User -->
        </div>
        <!-- End of Topbar -->
    </div>
    <!-- End of Container -->
</header>
<!-- End of Header -->
