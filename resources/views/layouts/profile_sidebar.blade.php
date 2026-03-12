<div class="profile-sidebar">
    <div class="user-info">
        <figure class="mb-0">
            <img src="{{ asset('front/images/avatar.png') }}" alt="" srcset="">
        </figure>
        <div>
            <h6>{{ auth()->user()->name ?? 'عبدالرحمن الشيخ محمد' }}</h6>
            <h4>{{ auth()->user()->phone ?? '+90 554 864 60 20' }}</h4>
        </div>
    </div>
    <ul>
        <li class="{{ request()->routeIs('profile') ? 'active' : '' }}">
            <a href="{{ route('profile') }}">
                <span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <g id="vuesax_bulk_note" data-name="vuesax/bulk/note" transform="translate(-428 -252)">
                            <g id="note">
                                <path id="Vector" d="M0,0H24V24H0Z" transform="translate(428 252)" fill="none" opacity="0"/>
                                <path id="Vector-2" data-name="Vector" d="M16,4v9.75c0,3-1.79,4-4,4H4c-2.21,0-4-1-4-4V4C0,.75,1.79,0,4,0a2.237,2.237,0,0,0,.66,1.59,2.237,2.237,0,0,0,1.59.66h3.5A2.253,2.253,0,0,0,12,0C14.21,0,16,.75,16,4Z" transform="translate(432 256.25)" fill="#868692"/>
                                <path id="Vector-3" data-name="Vector" d="M8,2.25A2.253,2.253,0,0,1,5.75,4.5H2.25a2.25,2.25,0,0,1,0-4.5h3.5A2.253,2.253,0,0,1,8,2.25Z" transform="translate(436 254)" fill="#d3d3d8"/>
                                <g id="Group">
                                    <path id="Vector-4" data-name="Vector" d="M4.75,1.5h-4A.755.755,0,0,1,0,.75.755.755,0,0,1,.75,0h4A.755.755,0,0,1,5.5.75.755.755,0,0,1,4.75,1.5Z" transform="translate(435.25 264.25)" fill="#d3d3d8"/>
                                </g>
                                <g id="Group-2" data-name="Group">
                                    <path id="Vector-5" data-name="Vector" d="M8.75,1.5h-8A.755.755,0,0,1,0,.75.755.755,0,0,1,.75,0h8A.755.755,0,0,1,9.5.75.755.755,0,0,1,8.75,1.5Z" transform="translate(435.25 268.25)" fill="#d3d3d8"/>
                                </g>
                                <path id="Vector-6" data-name="Vector" d="M0,0H24V24H0Z" transform="translate(428 252)" fill="none" opacity="0"/>
                            </g>
                        </g>
                    </svg>
                </span>
                الطلبات
            </a>
        </li>
        <li class="{{ request()->routeIs('user.info') ? 'active' : '' }}">
            <a href="{{ route('user.info') }}">
                <span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <g id="vuesax_bulk_profile" data-name="vuesax/bulk/profile" transform="translate(-108 -252)">
                            <g id="profile">
                                <path id="Vector" d="M4.75,0a4.746,4.746,0,0,0-.12,9.49.807.807,0,0,1,.22,0h.07A4.746,4.746,0,0,0,4.75,0Z" transform="translate(115.25 254)" fill="#d3d3d8"/>
                                <path id="Vector-2" data-name="Vector" d="M12.12,1.395a9.929,9.929,0,0,0-10.15,0A3.947,3.947,0,0,0,0,4.625a3.914,3.914,0,0,0,1.96,3.21,9.239,9.239,0,0,0,5.08,1.41,9.239,9.239,0,0,0,5.08-1.41,3.945,3.945,0,0,0,1.96-3.23A3.937,3.937,0,0,0,12.12,1.395Z" transform="translate(112.96 264.755)" fill="#868692"/>
                                <path id="Vector-3" data-name="Vector" d="M0,0H24V24H0Z" transform="translate(108 252)" fill="none" opacity="0"/>
                            </g>
                        </g>
                    </svg>                                          
                </span>
                البيانات الشخصية
            </a>
        </li>
        <li>
            <a href="#">
                <span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <g id="vuesax_bulk_message-text" data-name="vuesax/bulk/message-text" transform="translate(-236 -252)">
                            <g id="message-text">
                                <path id="Vector" d="M0,10.97V4.99A4.993,4.993,0,0,1,5,0H15a4.993,4.993,0,0,1,5,4.99v6.98a4.991,4.991,0,0,1-5,4.98H13.5a1.014,1.014,0,0,0-.8.4l-1.5,1.99a1.421,1.421,0,0,1-2.4,0L7.3,17.35a1.112,1.112,0,0,0-.8-.4H5a4.991,4.991,0,0,1-5-4.98Z" transform="translate(238 254)" fill="#d3d3d8"/>
                                <path id="Vector-2" data-name="Vector" d="M10.75,1.5H.75A.755.755,0,0,1,0,.75.755.755,0,0,1,.75,0h10a.755.755,0,0,1,.75.75A.755.755,0,0,1,10.75,1.5Z" transform="translate(242.25 259.25)" fill="#868692"/>
                                <path id="Vector-3" data-name="Vector" d="M6.75,1.5h-6A.755.755,0,0,1,0,.75.755.755,0,0,1,.75,0h6A.755.755,0,0,1,7.5.75.755.755,0,0,1,6.75,1.5Z" transform="translate(242.25 264.25)" fill="#868692"/>
                                <path id="Vector-4" data-name="Vector" d="M0,0H24V24H0Z" transform="translate(236 252)" fill="none" opacity="0"/>
                            </g>
                        </g>
                    </svg>                                                                               
                </span>
                الرسائل
            </a>
        </li>
        <li>
            <a href="#">
                <span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <g id="vuesax_bulk_notification" data-name="vuesax/bulk/notification" transform="translate(-172 -188)">
                            <g id="notification">
                                <path id="Vector" d="M0,0H24V24H0Z" transform="translate(172 188)" fill="none" opacity="0"/>
                                <path id="Vector-2" data-name="Vector" d="M7.42,14.61a3.033,3.033,0,0,1-2.46-1.25.1.1,0,0,1,.01-.13l.06-.05a.874.874,0,0,0,.3-.66V8.6a4.426,4.426,0,0,1,1.78-3.52c.11-.08.13-.18.06-.28a1.594,1.594,0,0,1-.08-1.78,1.611,1.611,0,0,1,2.83,0,1.594,1.594,0,0,1-.08,1.78.2.2,0,0,0,.06.28A4.4,4.4,0,0,1,11.68,8.6v3.92a.852.852,0,0,0,.3.66l.06.05a.1.1,0,0,1,.01.13,3.045,3.045,0,0,1-2.46,1.25Z" transform="translate(177.08 191.07)" fill="#868692"/>
                                <path id="Vector-3" data-name="Vector" d="M12.39,3H1.61A1.61,1.61,0,0,1,0,1.39V1C0,.4.4,0,1.39,0h11.23C13.61,0,14,.4,14,1v.39A1.616,1.616,0,0,1,12.39,3Z" transform="translate(177 205.8)" fill="#d3d3d8"/>
                            </g>
                        </g>
                    </svg>                                          
                </span>
                التنبيهات
            </a>
            <span class="count">2</span>
        </li>
        <li>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="logout">
                <span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <g id="vuesax_bulk_logout" data-name="vuesax/bulk/logout" transform="translate(-556 -188)">
                            <g id="logout">
                                <path id="Vector" d="M0,0H24V24H0Z" transform="translate(556 188)" fill="none" opacity="0"/>
                                <path id="Vector-2" data-name="Vector" d="M10,14H5c-3,0-5-2-5-5V5C0,2,2,0,5,0h5a3,3,0,0,1,0,6c-.55,0-1,.45-1,1s.45,1,1,1a3,3,0,0,1,0,6Z" transform="translate(558 193)" fill="#d3d3d8"/>
                                <path id="Vector-3" data-name="Vector" d="M6.08,5.43,3.74,3.09a.747.747,0,1,1,1.06-1.06l2.34,2.34a.747.747,0,0,1,0,1.06Z" transform="translate(570.67 197.32)" fill="#868692"/>
                                <path id="Vector-4" data-name="Vector" d="M7.14,3.75H.75A.755.755,0,0,1,0,3,.755.755,0,0,1,.75,2.25H7.14c.4,0,.74.34.74.75s-.33.75-.74.75Z" transform="translate(567.86 198.5)" fill="#868692"/>
                                <path id="Vector-5" data-name="Vector" d="M4.8,2.85,2.46.51A.75.75,0,0,0,1.4.51L1.13.78A.741.741,0,0,0,1.4,1.84L2.68,3.12,1.4,4.4A.747.747,0,1,0,2.46,5.46L4.8,3.12a.2.2,0,0,0,0-.27Z" transform="translate(572.95 200.03)" fill="#868692"/>
                            </g>
                        </g>
                    </svg>                                          
                </span>
                تسجيل الخروج
            </a>
        </li>
    </ul>
</div>
