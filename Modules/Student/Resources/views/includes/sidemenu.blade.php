<div class="sidebar app-aside" id="sidebar">
    <div class="sidebar-container perfect-scrollbar">
        <nav>
            <div class="navbar-title"
                style="background: #354b9f;padding-bottom: 20px !important;color: #fff;font-size: 20px;">
                <span>Main Navigation</span>
            </div>
            <ul class="main-navigation-menu" style="margin-top: 0;">
                <li>
                    <a href="{{ route('student.index') }}">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="ti-home"></i>
                            </div>
                            <div class="item-inner">
                                <span class="title"> Home </span>
                            </div>
                        </div>
                    </a>
                </li>
               
                <li>
                    <a href="javascript:void(0)">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="fa fa-file" aria-hidden="true"></i>
                            </div>
                            <div class="item-inner" style="padding-left: 9px;">
                                <span class="title"> My Profile </span><i class="icon-arrow"></i>
                            </div>
                        </div>
                    </a>
                    <ul class="sub-menu">
                        
                        <li>
                            <a href="{{ route('student.show', ['student' => auth()->user()->student->id]) }}">
                                View Profile
                            </a>
                        </li>

                    </ul>
                </li>
                
                <li>
                    <a href="javascript:void(0)">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="fa fa-file" aria-hidden="true"></i>
                            </div>
                            <div class="item-inner" style="padding-left: 9px;">
                                <span class="title"> Working Experience </span><i class="icon-arrow"></i>
                            </div>
                        </div>
                    </a>
                    <ul class="sub-menu">
                        
                        <li>
                            <a href="{{ route('working-experience.index',['student' => auth()->user()->student->id]) }}">
                                View Working Experience
                            </a>
                        </li>
                        
                        <li>
                            <a href="{{ route('working-experience.create',['student' => auth()->user()->student->id]) }}">
                                Add Working Experience
                            </a>
                        </li>
                    </ul>
                </li>

                <li>
                    <a href="javascript:void(0)">
                        <div class="item-content">
                            <div class="item-media">
                                <i class="fa fa-file" aria-hidden="true"></i>
                            </div>
                            <div class="item-inner" style="padding-left: 9px;">
                                <span class="title"> Education </span><i class="icon-arrow"></i>
                            </div>
                        </div>
                    </a>
                    <ul class="sub-menu">
                        
                        <li>
                            <a href="{{ route('education.index',['student' => auth()->user()->student->id]) }}">
                                View Education
                            </a>
                        </li>
                        
                        <li>
                            <a href="{{ route('education.create',['student' => auth()->user()->student->id]) }}">
                                Add Education
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
    </div>
</div>