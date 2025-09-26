<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>


                <li class="{{ Route::is(['admin.dashboard']) ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}">
                        <i class="fe fe-home"></i>
                        <span>
                            Dashboard
                        </span>
                    </a>
                </li>

                <li
                    class="{{ Route::is(['admin.user.management', 'admin.user.add', 'admin.user.edit', 'admin.user.details']) ? 'active' : '' }}">
                    <a href="{{ route('admin.user.management') }}">
                        <i class="fa-solid fa-user"></i>
                        <span>User Management</span>
                    </a>
                </li>


                <li
                    class="{{ Route::is(['admin.quiz.management', 'admin.quiz.add', 'admin.quiz.edit']) ? 'active' : '' }}">
                    <a href="{{ route('admin.quiz.management') }}">
                        <i class="fa-solid fa-list"></i>
                        <span>Quiz Management</span>
                    </a>
                </li>
{{-- 
                <li
                    class="{{ Route::is(['admin.question.management', 'admin.question.add', 'admin.question.edit']) ? 'active' : '' }}">
                    <a href="{{ route('admin.question.management') }}">
                        <i class="fa-solid fa-question"></i>
                        <span>Question Management</span>
                    </a>
                </li> --}}

                {{-- <li
                    class="{{ Route::is(['admin.answer.management', 'admin.answer.add', 'admin.answer.edit']) ? 'active' : '' }}">
                    <a href="{{ route('admin.answer.management') }}">
                        <i class="fa-solid fa-check"></i>
                        <span>Answer Management</span>
                    </a>
                </li> --}}

                <li
                    class="{{ Route::is(['admin.notes.management', 'admin.notes.add', 'admin.notes.edit']) ? 'active' : '' }}">
                    <a href="{{ route('admin.notes.management') }}">
                        <i class="fa-solid fa-notes-medical"></i>
                        <span>Notes Management</span>
                    </a>
                </li>
                
                
                <li
                    class="{{ Route::is(['admin.fragnance.management', 'admin.fragrance.add', 'admin.fragrance.edit']) ? 'active' : '' }}">
                    <a href="{{ route('admin.fragnance.management') }}">
                        <i class="fa-solid fa-flask"></i>
                        <span>Fragnance Management</span>
                    </a>
                </li>


                <li
                    class="{{ Route::is(['admin.scent.management', 'admin.scent.add', 'admin.scent.edit']) ? 'active' : '' }}">
                    <a href="{{ route('admin.scent.management') }}">
                        <i class="fa-solid fa-spray-can-sparkles"></i>
                        <span>Scent Management</span>
                    </a>
                </li>

               <li class="{{ Route::is(['admin.collection.management']) ? 'active' : '' }}">
                    <a href="{{ route('admin.collection.management') }}">
                        <i class="fa-solid fa-layer-group"></i>
                        <span>Collection Management</span>
                    </a>
                </li>
                
                <li class="{{ Route::is(['admin.sotd.management']) ? 'active' : '' }}">
                    <a href="{{ route('admin.sotd.management') }}">
                        <i class="fa-solid fa-calendar"></i>
                        <span>Scent of the Day</span>
                    </a>
                </li>
                
                
                 <li class="{{ Route::is(['admin.layer.management']) ? 'active' : '' }}">
                    <a href="{{ route('admin.layer.management') }}">
                        <i class="fa-solid fa-mortar-pestle"></i>
                        <span>Layer Management</span>
                    </a>
                </li>
                
                <li class="{{ Route::is(['admin.tray.management']) ? 'active' : '' }}">
                    <a href="{{ route('admin.tray.management') }}">
                        <i class="fa-solid fa-bars"></i>
                        <span>Tray Management</span>
                    </a>
                </li>
                
                 <li
                    class="{{ Route::is(['admin.notification.management', 'admin.add.notification']) ? 'active' : '' }}">
                    <a href="{{ route('admin.notification.management') }}">
                        <i class="fa-solid fa-bell-concierge"></i>
                        <span>
                            Notifications
                        </span>
                    </a>
                </li> 


                <li
                    class="{{ Route::is(['admin.lead.management', 'admin.lead.detail', 'admin.lead.delete']) ? 'active' : '' }}">
                    <a href="{{ route('admin.lead.management') }}">
                        <i class="fa-solid fa-phone"></i>
                        <span>
                            Contact Leads
                        </span>
                    </a>
                </li>
                

                <li class="submenu ">
                    <a href="#" class="{{ Route::is(['admin.terms']) ? 'subdrop' : '' }}">
                        <i class="fa-regular fa-file-lines"></i>
                        <span>
                            CMS
                        </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul
                        style="display: {{ Route::is(['admin.terms', 'admin.working', 'admin.privacy']) ? 'block' : 'none' }};">
                        <li>
                            <a class="" href="{{ route('admin.terms') }}">
                                Terms & Conditions
                            </a>
                        </li>

                        <li>
                            <a class="" href="{{ route('admin.privacy') }}">
                                Privacy Policy
                            </a>
                        </li>
                    </ul>
                </li>
                
                
                
                
                 
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                

            </ul>
        </div>
    </div>
</div>
