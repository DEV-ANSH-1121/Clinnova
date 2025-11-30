<!--
Product: Metronic is a toolkit of UI components built with Tailwind CSS for developing scalable web applications quickly and efficiently
Version: v9.3.4
Author: Keenthemes
Contact: support@keenthemes.com
Website: https://www.keenthemes.com
Support: https://devs.keenthemes.com
Follow: https://www.twitter.com/keenthemes
License: https://keenthemes.com/metronic/tailwind/docs/getting-started/license
-->
<!DOCTYPE html>
<html class="h-full" data-kt-theme="true" data-kt-theme-mode="light" dir="ltr" lang="en">

<head>
    <base href="../../" />
    <title>Metronic - Tailwind CSS</title>
    <meta charset="utf-8" />
    <meta content="follow, index" name="robots" />
    <link href="https://127.0.0.1:8001/metronic-html-starter-kit/layout-1/index.html" rel="canonical" />
    <meta content="width=device-width, initial-scale=1, shrink-to-fit=no" name="viewport" />
    <meta content="" name="description" />
    <meta content="@keenthemes" name="twitter:site" />
    <meta content="@keenthemes" name="twitter:creator" />
    <meta content="summary_large_image" name="twitter:card" />
    <meta content="Metronic - Tailwind CSS " name="twitter:title" />
    <meta content="" name="twitter:description" />
    <meta content="assets/media/app/og-image.png" name="twitter:image" />
    <meta content="https://127.0.0.1:8001/metronic-html-starter-kit/layout-1/index.html" property="og:url" />
    <meta content="en_US" property="og:locale" />
    <meta content="website" property="og:type" />
    <meta content="@keenthemes" property="og:site_name" />
    <meta content="Metronic - Tailwind CSS " property="og:title" />
    <meta content="" property="og:description" />
    <meta content="assets/media/app/og-image.png" property="og:image" />
    <link href="assets/media/app/apple-touch-icon.png" rel="apple-touch-icon" sizes="180x180" />
    <link href="assets/media/app/favicon-32x32.png" rel="icon" sizes="32x32" type="image/png" />
    <link href="assets/media/app/favicon-16x16.png" rel="icon" sizes="16x16" type="image/png" />
    <link href="assets/media/app/favicon.ico" rel="shortcut icon" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="assets/vendors/apexcharts/apexcharts.css" rel="stylesheet" />
    <link href="assets/vendors/keenicons/styles.bundle.css" rel="stylesheet" />
    <link href="assets/css/styles.css" rel="stylesheet" />
</head>

<body class="antialiased flex h-full text-base text-foreground bg-background demo1 kt-sidebar-fixed kt-header-fixed">
    <!-- Theme Mode -->
    <script>
        const defaultThemeMode = 'light'; // light|dark|system
        let themeMode;

        if (document.documentElement) {
            if (localStorage.getItem('kt-theme')) {
                themeMode = localStorage.getItem('kt-theme');
            } else if (document.documentElement.hasAttribute('data-kt-theme-mode')) {
                themeMode = document.documentElement.getAttribute('data-kt-theme-mode');
            } else {
                themeMode = defaultThemeMode;
            }

            if (themeMode === 'system') {
                themeMode = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            }

            document.documentElement.classList.add(themeMode);
        }
    </script>
    <!-- End of Theme Mode -->
    <!-- Page -->
    <!-- Main -->
    <div class="flex grow">
        <!-- Sidebar -->
        <div class="kt-sidebar bg-background border-e border-e-border fixed top-0 bottom-0 z-20 hidden lg:flex flex-col items-stretch shrink-0 [--kt-drawer-enable:true] lg:[--kt-drawer-enable:false]"
            data-kt-drawer="true" data-kt-drawer-class="kt-drawer kt-drawer-start top-0 bottom-0" id="sidebar">
            <div class="kt-sidebar-header hidden lg:flex items-center relative justify-between px-3 lg:px-6 shrink-0"
                id="sidebar_header">
                <a class="dark:hidden" href="#">
                    <img class="default-logo min-h-[22px] max-w-none" src="assets/media/app/default-logo.svg" />
                    <img class="small-logo min-h-[22px] max-w-none" src="assets/media/app/mini-logo.svg" />
                </a>
                <a class="hidden dark:block" href="#">
                    <img class="default-logo min-h-[22px] max-w-none" src="assets/media/app/default-logo-dark.svg" />
                    <img class="small-logo min-h-[22px] max-w-none" src="assets/media/app/mini-logo.svg" />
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
                <div class="kt-scrollable-y-hover grow shrink-0 flex ps-2 lg:ps-5 pe-1 lg:pe-3"
                    data-kt-scrollable="true" data-kt-scrollable-dependencies="#sidebar_header"
                    data-kt-scrollable-height="auto" data-kt-scrollable-offset="0px"
                    data-kt-scrollable-wrappers="#sidebar_content" id="sidebar_scrollable">
                    <!-- Sidebar Menu -->
                    <div class="kt-menu flex flex-col grow gap-1" data-kt-menu="true"
                        data-kt-menu-accordion-expand-all="false" id="sidebar_menu">
                        <div class="kt-menu-item" data-kt-menu-item-toggle="accordion"
                            data-kt-menu-item-trigger="click">
                            <div class="kt-menu-link flex items-center grow cursor-pointer border border-transparent gap-[10px] ps-[10px] pe-[10px] py-[6px]"
                                tabindex="0">
                                <span class="kt-menu-icon items-start text-muted-foreground w-[20px]">
                                    <i class="ki-filled ki-element-11 text-lg"> </i>
                                </span>
                                <span
                                    class="kt-menu-title text-sm font-medium text-foreground kt-menu-item-active:text-primary kt-menu-link-hover:!text-primary">
                                    Dashboards </span>
                                <span
                                    class="kt-menu-arrow text-muted-foreground w-[20px] shrink-0 justify-end ms-1 me-[-10px]">
                                    <span class="inline-flex kt-menu-item-show:hidden">
                                        <i class="ki-filled ki-plus text-[11px]"> </i>
                                    </span>
                                    <span class="hidden kt-menu-item-show:inline-flex">
                                        <i class="ki-filled ki-minus text-[11px]"> </i>
                                    </span>
                                </span>
                            </div>
                            <div
                                class="kt-menu-accordion gap-1 ps-[10px] relative before:absolute before:start-[20px] before:top-0 before:bottom-0 before:border-s before:border-border">
                                <div class="kt-menu-item">
                                    <a class="kt-menu-link border border-transparent items-center grow kt-menu-item-active:bg-accent/60 dark:menu-item-active:border-border kt-menu-item-active:rounded-lg hover:bg-accent/60 hover:rounded-lg gap-[14px] ps-[10px] pe-[10px] py-[8px]"
                                        href="html/layout-1.html" tabindex="0">
                                        <span
                                            class="kt-menu-bullet flex w-[6px] -start-[3px] rtl:start-0 relative before:absolute before:top-0 before:size-[6px] before:rounded-full rtl:before:translate-x-1/2 before:-translate-y-1/2 kt-menu-item-active:before:bg-primary kt-menu-item-hover:before:bg-primary">
                                        </span>
                                        <span
                                            class="kt-menu-title text-2sm font-normal text-foreground kt-menu-item-active:text-primary kt-menu-item-active:font-semibold kt-menu-link-hover:!text-primary">
                                            Light Sidebar
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="kt-menu-item pt-2.25 pb-px">
                            <span
                                class="kt-menu-heading uppercase text-xs font-medium text-muted-foreground ps-[10px] pe-[10px]">
                                User </span>
                        </div>
                        <div class="kt-menu-item" data-kt-menu-item-toggle="accordion"
                            data-kt-menu-item-trigger="click">
                            <div class="kt-menu-link flex items-center grow cursor-pointer border border-transparent gap-[10px] ps-[10px] pe-[10px] py-[6px]"
                                tabindex="0">
                                <span class="kt-menu-icon items-start text-muted-foreground w-[20px]">
                                    <i class="ki-filled ki-profile-circle text-lg"> </i>
                                </span>
                                <span
                                    class="kt-menu-title text-sm font-medium text-foreground kt-menu-item-active:text-primary kt-menu-link-hover:!text-primary">
                                    Public Profile </span>
                                <span
                                    class="kt-menu-arrow text-muted-foreground w-[20px] shrink-0 justify-end ms-1 me-[-10px]">
                                    <span class="inline-flex kt-menu-item-show:hidden">
                                        <i class="ki-filled ki-plus text-[11px]"> </i>
                                    </span>
                                    <span class="hidden kt-menu-item-show:inline-flex">
                                        <i class="ki-filled ki-minus text-[11px]"> </i>
                                    </span>
                                </span>
                            </div>
                            <div
                                class="kt-menu-accordion gap-1 ps-[10px] relative before:absolute before:start-[20px] before:top-0 before:bottom-0 before:border-s before:border-border">
                                <div class="kt-menu-item">
                                    <a class="kt-menu-link border border-transparent items-center grow kt-menu-item-active:bg-accent/60 dark:menu-item-active:border-border kt-menu-item-active:rounded-lg hover:bg-accent/60 hover:rounded-lg gap-[14px] ps-[10px] pe-[10px] py-[8px]"
                                        href="#" tabindex="0">
                                        <span
                                            class="kt-menu-bullet flex w-[6px] -start-[3px] rtl:start-0 relative before:absolute before:top-0 before:size-[6px] before:rounded-full rtl:before:translate-x-1/2 before:-translate-y-1/2 kt-menu-item-active:before:bg-primary kt-menu-item-hover:before:bg-primary">
                                        </span>
                                        <span
                                            class="kt-menu-title text-2sm font-normal text-foreground kt-menu-item-active:text-primary kt-menu-item-active:font-semibold kt-menu-link-hover:!text-primary">
                                            Works
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End of Sidebar Menu -->
                </div>
            </div>
        </div>
        <!-- End of Sidebar -->
        <!-- Wrapper -->
        <div class="kt-wrapper flex grow flex-col">
            <!-- Header -->
            <header class="kt-header fixed top-0 z-10 start-0 end-0 flex items-stretch shrink-0 bg-background"
                data-kt-sticky="true" data-kt-sticky-class="border-b border-border" data-kt-sticky-name="header"
                id="header">
                <!-- Container -->
                <div class="kt-container-fixed flex items-stretch lg:gap-4 relative" id="headerContainer">
                    <!-- Mobile Logo -->
                    <div class="flex gap-2.5 lg:hidden items-center -ms-1">
                        <a class="shrink-0" href="#">
                            <img class="max-h-[25px] w-full" src="assets/media/app/mini-logo.svg" />
                        </a>
                        <div class="flex items-center">
                            <button class="kt-btn kt-btn-icon kt-btn-ghost" data-kt-drawer-toggle="#sidebar">
                                <i class="ki-filled ki-menu"> </i>
                            </button>
                            <button class="kt-btn kt-btn-icon kt-btn-ghost"
                                data-kt-drawer-toggle="#mega_menu_wrapper">
                                <i class="ki-filled ki-burger-menu-2"> </i>
                            </button>
                        </div>
                    </div>
                    <!-- End of Mobile Logo -->
                    <!-- Topbar (moved absolutely to top right corner) -->
                    <div class="flex items-center gap-2.5 absolute top-0 right-0 mt-2 me-6">
                        <!-- User -->
                        <div class="shrink-0" data-kt-dropdown="true" data-kt-dropdown-offset="10px, 10px"
                            data-kt-dropdown-offset-rtl="-20px, 10px" data-kt-dropdown-placement="bottom-end"
                            data-kt-dropdown-placement-rtl="bottom-start" data-kt-dropdown-trigger="click">
                            <div class="cursor-pointer shrink-0" data-kt-dropdown-toggle="true">
                                <img alt="" class="size-9 rounded-full border-2 border-green-500 shrink-0"
                                    src="assets/media/avatars/300-2.png" />
                            </div>
                            <div class="kt-dropdown-menu w-[250px]" data-kt-dropdown-menu="true">
                                <div class="flex items-center justify-between px-2.5 py-1.5 gap-1.5">
                                    <div class="flex items-center gap-2">
                                        <img alt=""
                                            class="size-9 shrink-0 rounded-full border-2 border-green-500"
                                            src="assets/media/avatars/300-2.png" />
                                        <div class="flex flex-col gap-1.5">
                                            <span class="text-sm text-foreground font-semibold leading-none"> Cody
                                                Fisher </span>
                                            <a class="text-xs text-secondary-foreground hover:text-primary font-medium leading-none"
                                                href="#"> c.fisher@gmail.com </a>
                                        </div>
                                    </div>
                                    <span class="kt-badge kt-badge-sm kt-badge-primary kt-badge-outline"> Pro </span>
                                </div>
                                <ul class="kt-dropdown-menu-sub">
                                    <li>
                                        <div class="kt-dropdown-menu-separator"></div>
                                    </li>
                                    <li>
                                        <a class="kt-dropdown-menu-link" href="#">
                                            <i class="ki-filled ki-profile-circle"> </i>
                                            My Profile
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
                                            <span class="font-medium text-2sm"> Dark Mode </span>
                                        </span>
                                        <input class="kt-switch" data-kt-theme-switch-state="dark"
                                            data-kt-theme-switch-toggle="true" name="check" type="checkbox"
                                            value="1" />
                                    </div>
                                    <a class="kt-btn kt-btn-outline justify-center w-full" href="#"> Log out
                                    </a>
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
            <!-- Content -->
            <main class="grow pt-5" id="content" role="content">
                <!-- Container -->
                <div class="kt-container-fixed" id="contentContainer"></div>
                <!-- End of Container -->
                <!-- Container -->
                <div class="kt-container-fixed">
                    <div class="flex flex-wrap items-center lg:items-end justify-between gap-5 pb-7.5">
                        <div class="flex flex-col justify-center gap-2">
                            <h1 class="text-xl font-medium leading-none text-mono">Dashboard</h1>
                            <div class="flex items-center gap-2 text-sm font-normal text-secondary-foreground">Central
                                Hub for Personal Customization</div>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <a class="kt-btn kt-btn-outline" href="#"> View Profile </a>
                        </div>
                    </div>
                </div>
                <!-- End of Container -->
                <!-- Container -->
                <div class="kt-container-fixed">
                    <div class="animate-pulse bg-accent rounded-lg grow h-screen" data-slot="skeleton"></div>
                </div>
                <!-- End of Container -->
            </main>
            <!-- End of Content -->
            <!-- Footer -->
            <footer class="kt-footer">
                <!-- Container -->
                <div class="kt-container-fixed">
                    <div class="flex flex-col md:flex-row justify-center md:justify-between items-center gap-3 py-5">
                        <div class="flex order-2 md:order-1 gap-2 font-normal text-sm">
                            <span class="text-secondary-foreground"> 2025© </span>
                            <a class="text-secondary-foreground hover:text-primary" href="https://keenthemes.com">
                                Keenthemes Inc. </a>
                        </div>
                        <nav class="flex order-1 md:order-2 gap-4 font-normal text-sm text-secondary-foreground">
                            <a class="hover:text-primary" href="https://keenthemes.com/metronic/tailwind/docs"> Docs
                            </a>
                            <a class="hover:text-primary" href="https://1.envato.market/Vm7VRE"> Purchase </a>
                            <a class="hover:text-primary"
                                href="https://keenthemes.com/metronic/tailwind/docs/getting-started/license"> FAQ </a>
                            <a class="hover:text-primary" href="https://devs.keenthemes.com"> Support </a>
                            <a class="hover:text-primary"
                                href="https://keenthemes.com/metronic/tailwind/docs/getting-started/license"> License
                            </a>
                        </nav>
                    </div>
                </div>
                <!-- End of Container -->
            </footer>
            <!-- End of Footer -->
        </div>
        <!-- End of Wrapper -->
    </div>
    <!-- End of Main -->

    <!-- End of Page -->
    <!-- Scripts -->
    <script src="assets/js/core.bundle.js"></script>
    <script src="assets/vendors/ktui/ktui.min.js"></script>
    <script src="assets/vendors/apexcharts/apexcharts.min.js"></script>
    <script src="assets/js/widgets/general.js"></script>
    <script src="assets/js/layouts/demo1.js"></script>
    <!-- End of Scripts -->
</body>

</html>
