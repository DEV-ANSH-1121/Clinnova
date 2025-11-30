<div class="kt-sidebar bg-background border-e border-e-border fixed top-0 bottom-0 z-20 hidden lg:flex flex-col items-stretch shrink-0 [--kt-drawer-enable:true] lg:[--kt-drawer-enable:false]"
    data-kt-drawer="true" data-kt-drawer-class="kt-drawer kt-drawer-start top-0 bottom-0" id="sidebar">
    <div class="kt-sidebar-header hidden lg:flex items-center relative justify-between px-3 lg:px-6 shrink-0"
        id="sidebar_header">
        <a class="dark:hidden" href="{{ route('admin.dashboard') }}" wire:navigate>
            <span class="default-logo text-xl font-bold text-primary">{{ config('app.name') }}</span>
            <span class="small-logo text-lg font-bold text-primary">{{ config('app.name') }}</span>
        </a>
        <a class="hidden dark:block" href="{{ route('admin.dashboard') }}" wire:navigate>
            <span class="default-logo text-xl font-bold text-primary">{{ config('app.name') }}</span>
            <span class="small-logo text-lg font-bold text-primary">{{ config('app.name') }}</span>
        </a>
        <button
            class="kt-btn kt-btn-outline kt-btn-icon size-[30px] absolute start-full top-2/4 -translate-x-2/4 -translate-y-2/4 rtl:translate-x-2/4"
            data-kt-toggle="body" data-kt-toggle-class="kt-sidebar-collapse" id="sidebar_toggle">
            <i
                class="ki-filled ki-black-left-line kt-toggle-active:rotate-180 transition-all duration-300 rtl:translate rtl:rotate-180 rtl:kt-toggle-active:rotate-0">
            </i>
        </button>
    </div>
    <div class="kt-sidebar-content flex grow shrink-0 py-5 pe-2" id="sidebar_content">
        <div class="kt-scrollable-y-hover grow shrink-0 flex ps-2 lg:ps-5 pe-1 lg:pe-3" data-kt-scrollable="true"
            data-kt-scrollable-dependencies="#sidebar_header" data-kt-scrollable-height="auto"
            data-kt-scrollable-offset="0px" data-kt-scrollable-wrappers="#sidebar_content" id="sidebar_scrollable">
            <!-- Sidebar Menu -->
            <div class="kt-menu flex flex-col grow gap-1" data-kt-menu="true" data-kt-menu-accordion-expand-all="false"
                id="sidebar_menu">

                <!-- Dashboard -->
                <div class="kt-menu-item">
                    <a class="kt-menu-link border border-transparent items-center grow kt-menu-item-active:bg-accent/60 dark:menu-item-active:border-border kt-menu-item-active:rounded-lg hover:bg-accent/60 hover:rounded-lg gap-[10px] ps-[10px] pe-[10px] py-[6px] {{ request()->routeIs('admin.dashboard') ? 'kt-menu-item-active' : '' }}"
                        href="{{ route('admin.dashboard') }}" wire:navigate tabindex="0">
                        <span class="kt-menu-icon items-start text-muted-foreground w-[20px]">
                            <i class="ki-filled ki-home text-lg"> </i>
                        </span>
                        <span
                            class="kt-menu-title text-sm font-medium text-foreground kt-menu-item-active:text-primary kt-menu-link-hover:!text-primary">
                            {{ __('common.dashboard') }}
                        </span>
                    </a>
                </div>

                <!-- Appointments -->
                <div class="kt-menu-item">
                    <a class="kt-menu-link border border-transparent items-center grow kt-menu-item-active:bg-accent/60 dark:menu-item-active:border-border kt-menu-item-active:rounded-lg hover:bg-accent/60 hover:rounded-lg gap-[10px] ps-[10px] pe-[10px] py-[6px] {{ request()->routeIs('admin.appointments.*') ? 'kt-menu-item-active' : '' }}"
                        href="{{ route('admin.appointments.index') }}" wire:navigate tabindex="0">
                        <span class="kt-menu-icon items-start text-muted-foreground w-[20px]">
                            <i class="ki-filled ki-calendar text-lg"> </i>
                        </span>
                        <span
                            class="kt-menu-title text-sm font-medium text-foreground kt-menu-item-active:text-primary kt-menu-link-hover:!text-primary">
                            {{ __('common.appointments') }}
                        </span>
                    </a>
                </div>

                <!-- Services -->
                <div class="kt-menu-item">
                    <a class="kt-menu-link border border-transparent items-center grow kt-menu-item-active:bg-accent/60 dark:menu-item-active:border-border kt-menu-item-active:rounded-lg hover:bg-accent/60 hover:rounded-lg gap-[10px] ps-[10px] pe-[10px] py-[6px] {{ request()->routeIs('admin.services.*') ? 'kt-menu-item-active' : '' }}"
                        href="{{ route('admin.services.index') }}" wire:navigate tabindex="0">
                        <span class="kt-menu-icon items-start text-muted-foreground w-[20px]">
                            <i class="ki-filled ki-setting-2 text-lg"> </i>
                        </span>
                        <span
                            class="kt-menu-title text-sm font-medium text-foreground kt-menu-item-active:text-primary kt-menu-link-hover:!text-primary">
                            {{ __('common.services') }}
                        </span>
                    </a>
                </div>

                <!-- Doctors -->
                <div class="kt-menu-item">
                    <a class="kt-menu-link border border-transparent items-center grow kt-menu-item-active:bg-accent/60 dark:menu-item-active:border-border kt-menu-item-active:rounded-lg hover:bg-accent/60 hover:rounded-lg gap-[10px] ps-[10px] pe-[10px] py-[6px] {{ request()->routeIs('admin.doctors.*') ? 'kt-menu-item-active' : '' }}"
                        href="{{ route('admin.doctors.index') }}" wire:navigate tabindex="0">
                        <span class="kt-menu-icon items-start text-muted-foreground w-[20px]">
                            <i class="ki-filled ki-profile-circle text-lg"> </i>
                        </span>
                        <span
                            class="kt-menu-title text-sm font-medium text-foreground kt-menu-item-active:text-primary kt-menu-link-hover:!text-primary">
                            {{ __('common.doctors') }}
                        </span>
                    </a>
                </div>

                <!-- Staff -->
                <div class="kt-menu-item">
                    <a class="kt-menu-link border border-transparent items-center grow kt-menu-item-active:bg-accent/60 dark:menu-item-active:border-border kt-menu-item-active:rounded-lg hover:bg-accent/60 hover:rounded-lg gap-[10px] ps-[10px] pe-[10px] py-[6px] {{ request()->routeIs('admin.staff.*') ? 'kt-menu-item-active' : '' }}"
                        href="{{ route('admin.staff.index') }}" wire:navigate tabindex="0">
                        <span class="kt-menu-icon items-start text-muted-foreground w-[20px]">
                            <i class="ki-filled ki-profile-user text-lg"> </i>
                        </span>
                        <span
                            class="kt-menu-title text-sm font-medium text-foreground kt-menu-item-active:text-primary kt-menu-link-hover:!text-primary">
                            {{ __('common.staff') }}
                        </span>
                    </a>
                </div>

                <!-- Customers -->
                <div class="kt-menu-item">
                    <a class="kt-menu-link border border-transparent items-center grow kt-menu-item-active:bg-accent/60 dark:menu-item-active:border-border kt-menu-item-active:rounded-lg hover:bg-accent/60 hover:rounded-lg gap-[10px] ps-[10px] pe-[10px] py-[6px] {{ request()->routeIs('admin.customers.*') ? 'kt-menu-item-active' : '' }}"
                        href="{{ route('admin.customers.index') }}" wire:navigate tabindex="0">
                        <span class="kt-menu-icon items-start text-muted-foreground w-[20px]">
                            <i class="ki-filled ki-people text-lg"> </i>
                        </span>
                        <span
                            class="kt-menu-title text-sm font-medium text-foreground kt-menu-item-active:text-primary kt-menu-link-hover:!text-primary">
                            {{ __('common.customers') }}
                        </span>
                    </a>
                </div>

                <!-- Gallery Media -->
                <div class="kt-menu-item">
                    <a class="kt-menu-link border border-transparent items-center grow kt-menu-item-active:bg-accent/60 dark:menu-item-active:border-border kt-menu-item-active:rounded-lg hover:bg-accent/60 hover:rounded-lg gap-[10px] ps-[10px] pe-[10px] py-[6px] {{ request()->routeIs('admin.gallery.index') ? 'kt-menu-item-active' : '' }}"
                        href="{{ route('admin.gallery.index') }}" wire:navigate tabindex="0">
                        <span class="kt-menu-icon items-start text-muted-foreground w-[20px]">
                            <i class="ki-filled ki-picture text-lg"> </i>
                        </span>
                        <span
                            class="kt-menu-title text-sm font-medium text-foreground kt-menu-item-active:text-primary kt-menu-link-hover:!text-primary">
                            {{ __('common.Media') }}
                        </span>
                    </a>
                </div>

                <!-- Gallery Categories -->
                <div class="kt-menu-item">
                    <a class="kt-menu-link border border-transparent items-center grow kt-menu-item-active:bg-accent/60 dark:menu-item-active:border-border kt-menu-item-active:rounded-lg hover:bg-accent/60 hover:rounded-lg gap-[10px] ps-[10px] pe-[10px] py-[6px] {{ request()->routeIs('admin.gallery.categories.*') ? 'kt-menu-item-active' : '' }}"
                        href="{{ route('admin.gallery.categories.index') }}" wire:navigate tabindex="0">
                        <span class="kt-menu-icon items-start text-muted-foreground w-[20px]">
                            <i class="ki-filled ki-category text-lg"> </i>
                        </span>
                        <span
                            class="kt-menu-title text-sm font-medium text-foreground kt-menu-item-active:text-primary kt-menu-link-hover:!text-primary">
                            {{ __('common.Categories') }}
                        </span>
                    </a>
                </div>

                <!-- Offers -->
                <div class="kt-menu-item">
                    <a class="kt-menu-link border border-transparent items-center grow kt-menu-item-active:bg-accent/60 dark:menu-item-active:border-border kt-menu-item-active:rounded-lg hover:bg-accent/60 hover:rounded-lg gap-[10px] ps-[10px] pe-[10px] py-[6px] {{ request()->routeIs('admin.offers.*') ? 'kt-menu-item-active' : '' }}"
                        href="{{ route('admin.offers.index') }}" wire:navigate tabindex="0">
                        <span class="kt-menu-icon items-start text-muted-foreground w-[20px]">
                            <i class="ki-filled ki-tag text-lg"> </i>
                        </span>
                        <span
                            class="kt-menu-title text-sm font-medium text-foreground kt-menu-item-active:text-primary kt-menu-link-hover:!text-primary">
                            {{ __('common.offers') }}
                        </span>
                    </a>
                </div>

                <!-- FAQs -->
                <div class="kt-menu-item">
                    <a class="kt-menu-link border border-transparent items-center grow kt-menu-item-active:bg-accent/60 dark:menu-item-active:border-border kt-menu-item-active:rounded-lg hover:bg-accent/60 hover:rounded-lg gap-[10px] ps-[10px] pe-[10px] py-[6px] {{ request()->routeIs('admin.faqs.*') ? 'kt-menu-item-active' : '' }}"
                        href="{{ route('admin.faqs.index') }}" wire:navigate tabindex="0">
                        <span class="kt-menu-icon items-start text-muted-foreground w-[20px]">
                            <i class="ki-filled ki-question text-lg"> </i>
                        </span>
                        <span
                            class="kt-menu-title text-sm font-medium text-foreground kt-menu-item-active:text-primary kt-menu-link-hover:!text-primary">
                            {{ __('common.faqs') }}
                        </span>
                    </a>
                </div>

                <!-- Banners -->
                <div class="kt-menu-item">
                    <a class="kt-menu-link border border-transparent items-center grow kt-menu-item-active:bg-accent/60 dark:menu-item-active:border-border kt-menu-item-active:rounded-lg hover:bg-accent/60 hover:rounded-lg gap-[10px] ps-[10px] pe-[10px] py-[6px] {{ request()->routeIs('admin.banners.*') ? 'kt-menu-item-active' : '' }}"
                        href="{{ route('admin.banners.index') }}" wire:navigate tabindex="0">
                        <span class="kt-menu-icon items-start text-muted-foreground w-[20px]">
                            <i class="ki-filled ki-image text-lg"> </i>
                        </span>
                        <span
                            class="kt-menu-title text-sm font-medium text-foreground kt-menu-item-active:text-primary kt-menu-link-hover:!text-primary">
                            {{ __('common.banners') }}
                        </span>
                    </a>
                </div>

                <!-- Settings -->
                <div class="kt-menu-item">
                    <a class="kt-menu-link border border-transparent items-center grow kt-menu-item-active:bg-accent/60 dark:menu-item-active:border-border kt-menu-item-active:rounded-lg hover:bg-accent/60 hover:rounded-lg gap-[10px] ps-[10px] pe-[10px] py-[6px] {{ request()->routeIs('admin.settings') ? 'kt-menu-item-active' : '' }}"
                        href="{{ route('admin.settings') }}" wire:navigate tabindex="0">
                        <span class="kt-menu-icon items-start text-muted-foreground w-[20px]">
                            <i class="ki-filled ki-setting text-lg"> </i>
                        </span>
                        <span
                            class="kt-menu-title text-sm font-medium text-foreground kt-menu-item-active:text-primary kt-menu-link-hover:!text-primary">
                            {{ __('common.settings') }}
                        </span>
                    </a>
                </div>
            </div>
            <!-- End of Sidebar Menu -->
        </div>
    </div>
</div>
<!-- End of Sidebar -->
