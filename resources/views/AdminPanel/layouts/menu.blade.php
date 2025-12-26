<!--begin::Menu wrapper-->
<div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper overflow-scroll-x h-100">
    <!--begin::Scroll wrapper-->
    <div id="kt_app_sidebar_menu_scroll" class="scroll-y my-5 mx-3" data-kt-scroll="true" data-kt-scroll-activate="true"
        data-kt-scroll-height="auto" data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer"
        data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px" data-kt-scroll-save-state="true">
        <!--begin::Menu-->
        <div class="menu menu-column menu-rounded menu-sub-indention fw-semibold fs-6" id="#kt_app_sidebar_menu"
            data-kt-menu="true" data-kt-menu-expand="false">
            <div class="menu-item">
                <!--begin:Menu link-->
                <a class="menu-link {{ Route::currentRouteName() == 'dashboard' ? 'active' : '' }}"
                    href="{{ route('dashboard') }}">
                    <span class="menu-bullet mx-2">
                        <i class="fas fa-gauge"></i>
                    </span>
                    <span class="menu-title">{{ __('lang.dashboard') }}</span>
                </a>
                <!--end:Menu link-->
                <div class="menu-content">
                    <span class="menu-heading fw-bold text-uppercase fs-7 ps-1">Admin Controls</span>
                </div>
            </div>

            @if (auth()->user()->hasRole('superadmin'))
                <!--begin:Menu item-->
                <div class="menu-item">
                    <!--begin:Menu link-->
                    <a class="menu-link {{ in_array(Route::currentRouteName(), ['admins.index', 'admins.create', 'admins.edit']) ? 'active' : '' }}"
                        href="{{ route('admins.index') }}">
                        <span class="menu-bullet mx-2">
                            <i class="fas fa-user-shield"></i>
                        </span>
                        <span class="menu-title">{{ __('lang.admin') }}</span>
                    </a>
                    <!--end:Menu link-->
                </div>
            @endif



            @if (auth()->user()->hasRole('superadmin'))
                <div class="menu-item">

                    <!--begin:Menu link-->
                    <a class="menu-link {{ in_array(Route::currentRouteName(), ['role.index', 'role.create', 'role.edit']) ? 'active' : '' }}"
                        href="{{ route('role.index') }}">
                        <span class="menu-bullet mx-2">
                            <i class="fas fa-user-gear"></i>
                        </span>
                        <span class="menu-title">{{ __('lang.role') }}</span>
                    </a>
                    <!--end:Menu link-->
                </div>
            @endif


            @if (auth()->user()->can('view reports'))
                <div class="menu-item">
                    <!--begin:Menu link-->
                    <a class="menu-link {{ in_array(Route::currentRouteName(), ['reports.index', 'reports.create', 'reports.edit']) ? 'active' : '' }}"
                        href="{{ route('reports.index') }}">
                        <span class="menu-bullet mx-2">
                            <i class="fa fa-file" aria-hidden="true"></i>
                        </span>
                        <span class="menu-title">{{ __('lang.reports') }}</span>
                    </a>
                    <!--end:Menu link-->
                </div>
            @endif

            @if (auth()->user()->can('view clients'))
                <div class="menu-item">

                    <!--begin:Menu link-->
                    <a class="menu-link {{ in_array(Route::currentRouteName(), ['clients.index', 'clients.create', 'clients.edit']) ? 'active' : '' }}"
                        href="{{ route('clients.index') }}">
                        <span class="menu-bullet mx-2">
                            <i class="fa-solid fa-user"></i>
                        </span>
                        <span class="menu-title">{{ __('lang.clients') }}</span>
                    </a>
                    <!--end:Menu link-->
                </div>
            @endif

            <!-- Courses Section -->
            @if (auth()->user()->can('view courses') ||
                    auth()->user()->can('view categories') ||
                    auth()->user()->can('view lessons') ||
                    auth()->user()->can('view lectures'))
                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                    <span class="menu-link">
                        <span class="menu-bullet mx-2">
                            <i class="fas fa-graduation-cap"></i>
                        </span>
                        <span class="menu-title">{{ __('lang.courses') }}</span>
                        <span class="menu-arrow"></span>
                    </span>
                    <div class="menu-sub menu-sub-accordion">
                        @if (auth()->user()->can('view courses'))
                            <div class="menu-item">
                                <a class="menu-link {{ in_array(Route::currentRouteName(), ['courses.index', 'courses.create', 'courses.edit']) ? 'active' : '' }}"
                                    href="{{ route('courses.index') }}"> <span class="menu-bullet mx-2">
                                        <i class="fas fa-chalkboard-teacher"></i>
                                    </span>
                                    <span class="menu-title">{{ __('lang.courses') }}</span>
                                </a>
                            </div>
                        @endif
                        @if (auth()->user()->can('view categories'))
                            <div class="menu-item">
                                <a class="menu-link {{ in_array(Route::currentRouteName(), ['categories.index', 'categories.create', 'categories.edit']) ? 'active' : '' }}"
                                    href="{{ route('categories.index') }}"> <span class="menu-bullet mx-2">
                                        <i class="fas fa-folder-tree"></i>
                                    </span>
                                    <span class="menu-title">{{ __('lang.categories') }}</span>
                                </a>
                            </div>
                        @endif
                        @if (auth()->user()->can('view lessons'))
                            <div class="menu-item">
                                <a class="menu-link {{ in_array(Route::currentRouteName(), ['lessons.index', 'lessons.create', 'lessons.edit']) ? 'active' : '' }}"
                                    href="{{ route('lessons.index') }}">
                                    <span class="menu-bullet mx-2">
                                        <i class="fas fa-book-open"></i>
                                    </span>
                                    <span class="menu-title">{{ __('lang.lessons') }}</span>
                                </a>
                            </div>
                        @endif
                        @if (auth()->user()->can('view lectures'))
                            <div class="menu-item">
                                <a class="menu-link {{ in_array(Route::currentRouteName(), ['lectures.index', 'lectures.create', 'lectures.edit']) ? 'active' : '' }}"
                                    href="{{ route('lectures.index') }}"> <span class="menu-bullet mx-2">
                                        <i class="fas fa-play-circle"></i>
                                    </span>
                                    <span class="menu-title">{{ __('lang.lectures') }}</span>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Articles Section -->
            @if (auth()->user()->can('view articles') || auth()->user()->can('view CategoryArticle'))
                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                    <span class="menu-link">
                        <span class="menu-bullet mx-2">
                            <i class="fas fa-newspaper"></i>
                        </span>
                        <span class="menu-title">{{ __('lang.articles') }}</span>
                        <span class="menu-arrow"></span>
                    </span>
                    <div class="menu-sub menu-sub-accordion">
                        @if (auth()->user()->can('view articles'))
                            <div class="menu-item">
                                <a class="menu-link {{ in_array(Route::currentRouteName(), ['articles.index', 'articles.create', 'articles.edit']) ? 'active' : '' }}"
                                    href="{{ route('articles.index') }}"> <span class="menu-bullet mx-2">
                                        <i class="fas fa-file-lines"></i>
                                    </span>
                                    <span class="menu-title">{{ __('lang.articles') }}</span>
                                </a>
                            </div>
                        @endif
                        @if (auth()->user()->can('view CategoryArticle'))
                            <div class="menu-item">
                                <a class="menu-link" href="{{ route('category-articles.index') }}">
                                    <span class="menu-bullet mx-2">
                                        <i class="fas fa-folder"></i>
                                    </span>
                                    <span class="menu-title">{{ __('lang.category-articles') }}</span>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Researches Section -->
            @if (auth()->user()->can('view Reserches') || auth()->user()->can('view CategoryReserches'))
                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                    <span class="menu-link">
                        <span class="menu-bullet mx-2">
                            <i class="fas fa-microscope"></i>
                        </span>
                        <span class="menu-title">{{ __('lang.researches') }}</span>
                        <span class="menu-arrow"></span>
                    </span>
                    <div class="menu-sub menu-sub-accordion">
                        @if (auth()->user()->can('view Reserches'))
                            <div class="menu-item">
                                <a class="menu-link {{ in_array(Route::currentRouteName(), ['researches.index', 'researches.create', 'researches.edit']) ? 'active' : '' }}"
                                    href="{{ route('researches.index') }}"> <span class="menu-bullet mx-2">
                                        <i class="fas fa-flask"></i>
                                    </span>
                                    <span class="menu-title">{{ __('lang.researches') }}</span>
                                </a>
                            </div>
                        @endif
                        @if (auth()->user()->can('view CategoryReserches'))
                            <div class="menu-item">
                                <a class="menu-link" href="{{ route('category-researches.index') }}">
                                    <span class="menu-bullet mx-2">
                                        <i class="fas fa-folder"></i>
                                    </span>
                                    <span class="menu-title">{{ __('lang.category-researches') }}</span>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Consultations Section -->
            @if (auth()->user()->can('view consultations') || auth()->user()->can('view  CategoryConsultations'))
                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                    <span class="menu-link">
                        <span class="menu-bullet mx-2">
                            <i class="fas fa-comments"></i>
                        </span>
                        <span class="menu-title">{{ __('lang.consultations') }}</span>
                        <span class="menu-arrow"></span>
                    </span>
                    <div class="menu-sub menu-sub-accordion">
                        @if (auth()->user()->can('view consultations'))
                            <div class="menu-item">
                                <a class="menu-link {{ in_array(Route::currentRouteName(), ['consultations.index', 'consultations.create', 'consultations.edit']) ? 'active' : '' }}"
                                    href="{{ route('consultations.index') }}"> <span class="menu-bullet mx-2">
                                        <i class="fas fa-comment-dots"></i>
                                    </span>
                                    <span class="menu-title">{{ __('lang.consultations') }}</span>
                                </a>
                            </div>
                        @endif

                        @if (auth()->user()->can('view  CategoryConsultations'))
                            <div class="menu-item">
                                <a class="menu-link" href="{{ route('category_consultations.index') }}">
                                    <span class="menu-bullet mx-2">
                                        <i class="fas fa-folder"></i>
                                    </span>
                                    <span class="menu-title">{{ __('lang.category_consultations') }}</span>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            @if (auth()->user()->can('view pages'))
                <div class="menu-item">
                    <a class="menu-link {{ in_array(Route::currentRouteName(), ['pages.index', 'pages.create', 'pages.edit']) ? 'active' : '' }}"
                        href="{{ route('pages.index') }}"> <span class="menu-bullet mx-2">
                            <i class="fas fa-file-alt"></i>
                        </span>
                        <span class="menu-title">{{ __('lang.pages') }}</span>
                    </a>
                </div>
            @endif

            @if (auth()->user()->can('view countries'))
                <div class="menu-item">
                    <a class="menu-link {{ in_array(Route::currentRouteName(), ['countries.index', 'countries.create', 'countries.edit']) ? 'active' : '' }}"
                        href="{{ route('countries.index') }}"> <span class="menu-bullet mx-2">
                            <i class="fa fa-flag" aria-hidden="true"></i>
                        </span>
                        <span class="menu-title">{{ __('lang.countries') }}</span>
                    </a>
                </div>
            @endif

            @if (auth()->user()->can('view cities'))
                <div class="menu-item">
                    <a class="menu-link {{ in_array(Route::currentRouteName(), ['cities.index', 'cities.create', 'cities.edit']) ? 'active' : '' }}"
                        href="{{ route('cities.index') }}"> <span class="menu-bullet mx-2">
                            <i class="fa-solid fa-city"></i>
                        </span>
                        <span class="menu-title">{{ __('lang.cities') }}</span>
                    </a>
                </div>
            @endif

            @if (auth()->user()->can('view coupons'))
                <div class="menu-item">
                    <a class="menu-link {{ in_array(Route::currentRouteName(), ['coupons.index', 'coupons.create', 'coupons.edit']) ? 'active' : '' }}"
                        href="{{ route('coupons.index') }}"> <span class="menu-bullet mx-2">
                            <i class="fa-solid fa-gifts"></i>
                        </span>
                        <span class="menu-title">{{ __('lang.coupons') }}</span>
                    </a>
                </div>
            @endif


            {{-- @if (auth()->user()->can('view offers'))
                <div class="menu-item">
                    <a class="menu-link {{ in_array(Route::currentRouteName(), ['offers.index', 'offers.create', 'offers.edit']) ? 'active' : '' }}"
                        href="{{ route('offers.index') }}"> <span class="menu-bullet mx-2">
                            <i class="fas fa-gift"></i>
                        </span>
                        <span class="menu-title">{{ __('lang.offers') }}</span>
                    </a>
                </div>
            @endif --}}

            @if (auth()->user()->can('view facts'))
                <div class="menu-item">
                    <a class="menu-link {{ in_array(Route::currentRouteName(), ['facts.index', 'facts.create', 'facts.edit']) ? 'active' : '' }}"
                        href="{{ route('facts.index') }}"> <span class="menu-bullet mx-2">
                            <i class="fas fa-lightbulb"></i>
                        </span>
                        <span class="menu-title">{{ __('lang.facts') }}</span>
                    </a>
                </div>
            @endif

            @if (auth()->user()->can('view intros'))
                <div class="menu-item">
                    <a class="menu-link {{ in_array(Route::currentRouteName(), ['intros.index', 'intros.create', 'intros.edit']) ? 'active' : '' }}"
                        href="{{ route('intros.index') }}"> <span class="menu-bullet mx-2">
                            <i class="fas fa-film"></i>
                        </span>
                        <span class="menu-title">{{ __('lang.intros') }}</span>
                    </a>
                </div>
            @endif

            @if (auth()->user()->can('view questions'))
                <div class="menu-item">
                    <a class="menu-link {{ in_array(Route::currentRouteName(), ['questions.index', 'questions.create', 'questions.edit']) ? 'active' : '' }}"
                        href="{{ route('questions.index') }}"> <span class="menu-bullet mx-2">
                            <i class="fas fa-circle-question"></i>
                        </span>
                        <span class="menu-title">{{ __('lang.FAQS') }}</span>
                    </a>
                </div>
            @endif

            @if (auth()->user()->can('View Contact-Us'))
                <div class="menu-item">
                    <a class="menu-link {{ in_array(Route::currentRouteName(), ['contact-us.index', 'contact-us.create', 'contact-us.edit']) ? 'active' : '' }}"
                        href="{{ route('contact-us.index') }}">
                        <span class="menu-bullet mx-2">
                            <i class="fas fa-envelope"></i>
                        </span>
                        <span class="menu-title">{{ __('lang.Contact-Us') }}</span>
                    </a>
                </div>
            @endif

            @if (auth()->user()->can('update contacts'))
                <div class="menu-item">
                    <a class="menu-link {{ in_array(Route::currentRouteName(), ['contacts.index', 'contacts.create', 'contacts.edit']) ? 'active' : '' }}"
                        href="{{ route('contacts.edit') }}">
                        <span class="menu-bullet mx-2">
                            <i class="fas fa-address-book"></i>
                        </span>
                        <span class="menu-title">{{ __('lang.contacts') }}</span>
                    </a>
                </div>
            @endif

            @if (auth()->user()->can('view sections'))
                <div class="menu-item">
                    <a class="menu-link {{ in_array(Route::currentRouteName(), ['sections.index', 'sections.create', 'sections.edit']) ? 'active' : '' }}"
                        href="{{ route('sections.index') }}"> <span class="menu-bullet mx-2">
                            <i class="fa-solid fa-section"></i>
                        </span>
                        <span class="menu-title">{{ __('lang.sections') }}</span>
                    </a>
                </div>
            @endif

            @if (auth()->user()->can('update settings'))
                <div class="menu-item">
                    <a class="menu-link {{ in_array(Route::currentRouteName(), ['settings.index', 'settings.create', 'settings.edit']) ? 'active' : '' }}"
                        href="{{ route('settings.edit') }}">
                        <span class="menu-bullet mx-2">
                            <i class="fa-solid fa-gear"></i>
                        </span>
                        <span class="menu-title">{{ __('lang.settings') }}</span>
                    </a>
                </div>
            @endif

            @if (auth()->user()->can('view notifications'))
                <div class="menu-item">
                    <div class="menu-content">
                        <span class="menu-heading fw-bold text-uppercase fs-7 ps-1">Other Features</span>

                    </div>
                    <a class="menu-link {{ in_array(Route::currentRouteName(), ['notification.index', 'noificationt.create', 'nificationot.edit']) ? 'active' : '' }}"
                        href="{{ route('notification.index') }}">
                        <span class="menu-bullet mx-2">
                            <i class="fas fa-bell"></i>
                        </span>
                        <span class="menu-title">{{ __('lang.notifications') }}</span>
                    </a>
                </div>
            @endif

        </div>
    </div>
</div>

<style>
    .menu-link {
        transition: all 0.3s ease;
        padding: 0.75rem 1rem;
        color: #5E6278;
    }

    .menu-link:hover {
        background-color: #F4F6FA;
        color: #0010f7;
    }

    .menu-link:hover .menu-bullet i {
        color: #009EF7;
    }

    .menu-link.active {
        background-color: #E8F6FF;
        color: #009EF7;
    }

    .menu-link.active .menu-bullet i {
        color: #009EF7;
    }

    .menu-sub-accordion {
        padding-left: 1rem;
    }

    .menu-item.menu-accordion.show>.menu-link {
        background-color: #F4F6FA;
        color: #009EF7;
    }

    .menu-item.menu-accordion.show>.menu-link .menu-bullet i {
        color: #009EF7;
    }
</style>


<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll(".menu-item.menu-accordion").forEach((accordion) => {
            if (accordion.querySelector(".menu-link.active")) {
                accordion.classList.add("show");
            }
        });
    });
</script>
