<div class="app-sidebar">
    <div class="logo">
        <a href="<?= base_url() ?>" class="logo-icon">
            <span class="logo-text">My Thai Trips</span>
        </a>
        <div class="sidebar-user-switcher user-activity-online">
            <a href="#">
                <img src="<?= base_url() ?>admin_layout/assets/images/avatars/avatar.png">
                <span class="activity-indicator"></span>
                <span class="user-info-text">Welcome <br><span class="user-state-info">Admin</span></span>
            </a>
        </div>
    </div>

    <div class="app-menu">
        <ul class="accordion-menu">
            <li class="sidebar-title">Operations</li>

            <li>
                <a href="<?= base_url() ?>"><i class="material-icons-two-tone">dashboard</i>Dashboard</a>
            </li>

            <?php if (has_any_permission([
                'role.view', 'role.create', 'role.edit', 'role.delete',
                'permission.view', 'permission.create', 'permission.edit', 'permission.delete',
                'role_permission.assign',
                'user.view', 'user.create', 'user.edit', 'user.delete'
            ])): ?>
                <li>
                    <a href="#"><i class="fa fa-lock"></i>Roles & Permissions<i class="material-icons has-sub-menu">keyboard_arrow_right</i></a>
                    <ul class="sub-menu">
                        <?php if (has_any_permission(['role.view', 'role.create', 'role.edit', 'role.delete'])): ?>
                            <li><a href="<?= base_url('roles') ?>">Roles</a></li>
                        <?php endif; ?>
                        <?php if (has_any_permission(['permission.view', 'permission.create', 'permission.edit', 'permission.delete'])): ?>
                            <li><a href="<?= base_url('permissions') ?>">Permissions</a></li>
                        <?php endif; ?>
                        <?php if (has_permission('role_permission.assign')): ?>
                            <li><a href="<?= base_url('role-permissions') ?>">Role & Permissions</a></li>
                        <?php endif; ?>
                        <?php if (has_any_permission(['user.view', 'user.create', 'user.edit', 'user.delete'])): ?>
                            <li><a href="<?= base_url('users') ?>">Users</a></li>
                        <?php endif; ?>
                    </ul>
                </li>
            <?php endif; ?>

            <?php if (has_any_permission(['agent.view', 'agent.create', 'agent.edit', 'agent.delete'])): ?>
            <li>
                <a href="<?= base_url('agents') ?>"><i class="material-icons-two-tone">group</i>Agents</a>
            </li>
            <?php endif; ?>

            <?php if (has_any_permission(['tour.view', 'tour.create', 'tour.edit', 'tour.delete', 'destination.create', 'destination.edit', 'activity.create', 'activity.edit', 'attraction.view', 'attraction.create', 'attraction.edit',])): ?>
                <li>
                    <a href="#"><i class="material-icons-two-tone">luggage</i>Tour<i class="material-icons has-sub-menu">keyboard_arrow_right</i></a>
                    <ul class="sub-menu">
                        <?php if (has_any_permission(['tour.view', 'tour.create', 'tour.edit', 'tour.delete'])): ?>
                            <li><a href="<?= base_url('tours') ?>">All Tours</a></li>
                        <?php endif; ?>
                        <?php if (has_any_permission(['destination.view', 'destination.create', 'destination.edit', 'destination.delete'])): ?>
                            <li><a href="<?= base_url('destinations') ?>">Destinations</a></li>
                        <?php endif; ?>
                        <?php if (has_any_permission(['activity.view', 'activity.create', 'activity.edit', 'activity.delete'])): ?>
                            <li><a href="<?= base_url('activities') ?>">Activities</a></li>
                        <?php endif; ?>

                        <?php if (has_any_permission(['attraction.view', 'attraction.create', 'attraction.edit', 'attraction.delete'])): ?>
                        <li><a href="<?= base_url('attractions') ?>">Sightseeing/Attractions</a></li>
                        <?php endif; ?>

                    </ul>
                </li>
            <?php endif; ?>

            <?php if (has_any_permission(['booking.view', 'booking.create', 'booking.edit', 'booking.delete'])): ?>
            <li>
                <a href="<?= base_url('bookings') ?>"><i class="material-icons-two-tone">edit_calendar</i>Booking</a>
            </li>
            <?php endif; ?>

            <li>
                <a href="<?= base_url('auth/logout') ?>"><i class="material-icons-two-tone">logout</i>Logout</a>
            </li>

        </ul>
    </div>
</div>



<div class="app-container">
    <div class="app-header">
        <nav class="navbar navbar-light navbar-expand-lg">
            <div class="container-fluid">
                <div class="navbar-nav" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link hide-sidebar-toggle-button" href="#"><i class="material-icons">first_page</i></a>
                        </li>
                        <li class="nav-item dropdown hidden-on-mobile">
                            <a class="nav-link dropdown-toggle" href="#" id="addDropdownLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="material-icons">add</i>
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="addDropdownLink">
                                <li><a class="dropdown-item" href="#">New Agents</a></li>
                                <li><a class="dropdown-item" href="#">New Bookings</a></li>
                                <li><a class="dropdown-item" href="#">New Vehicle</a></li>
                            </ul>
                        </li>
                        
                    </ul>
    
                </div>
                <div class="d-flex">
                    <ul class="navbar-nav">
                        <!-- <li class="nav-item hidden-on-mobile">
                            <a class="nav-link active" href="#">Applications</a>
                        </li>
                        <li class="nav-item hidden-on-mobile">
                            <a class="nav-link" href="#">Reports</a>
                        </li>
                        <li class="nav-item hidden-on-mobile">
                            <a class="nav-link" href="#">Projects</a>
                        </li> -->
                       
                  
                        <!-- <li class="nav-item hidden-on-mobile">
                            <a class="nav-link nav-notifications-toggle" id="notificationsDropDown" href="#" data-bs-toggle="dropdown">4</a>
                            <div class="dropdown-menu dropdown-menu-end notifications-dropdown" aria-labelledby="notificationsDropDown">
                                <h6 class="dropdown-header">Notifications</h6>
                                <div class="notifications-dropdown-list">
                                    <a href="#">
                                        <div class="notifications-dropdown-item">
                                            <div class="notifications-dropdown-item-image">
                                                <span class="notifications-badge bg-info text-white">
                                                    <i class="material-icons-outlined">campaign</i>
                                                </span>
                                            </div>
                                            <div class="notifications-dropdown-item-text">
                                                <p class="bold-notifications-text">Donec tempus nisi sed erat vestibulum, eu suscipit ex laoreet</p>
                                                <small>19:00</small>
                                            </div>
                                        </div>
                                    </a>
                                    <a href="#">
                                        <div class="notifications-dropdown-item">
                                            <div class="notifications-dropdown-item-image">
                                                <span class="notifications-badge bg-danger text-white">
                                                    <i class="material-icons-outlined">bolt</i>
                                                </span>
                                            </div>
                                            <div class="notifications-dropdown-item-text">
                                                <p class="bold-notifications-text">Quisque ligula dui, tincidunt nec pharetra eu, fringilla quis mauris</p>
                                                <small>18:00</small>
                                            </div>
                                        </div>
                                    </a>
                                    <a href="#">
                                        <div class="notifications-dropdown-item">
                                            <div class="notifications-dropdown-item-image">
                                                <span class="notifications-badge bg-success text-white">
                                                    <i class="material-icons-outlined">alternate_email</i>
                                                </span>
                                            </div>
                                            <div class="notifications-dropdown-item-text">
                                                <p>Nulla id libero mattis justo euismod congue in et metus</p>
                                                <small>yesterday</small>
                                            </div>
                                        </div>
                                    </a>
                                    <a href="#">
                                        <div class="notifications-dropdown-item">
                                            <div class="notifications-dropdown-item-image">
                                                <span class="notifications-badge">
                                                    <img src="../../assets/images/avatars/avatar.png" alt="">
                                                </span>
                                            </div>
                                            <div class="notifications-dropdown-item-text">
                                                <p>Praesent sodales lobortis velit ac pellentesque</p>
                                                <small>yesterday</small>
                                            </div>
                                        </div>
                                    </a>
                                    <a href="#">
                                        <div class="notifications-dropdown-item">
                                            <div class="notifications-dropdown-item-image">
                                                <span class="notifications-badge">
                                                    <img src="../../assets/images/avatars/avatar.png" alt="">
                                                </span>
                                            </div>
                                            <div class="notifications-dropdown-item-text">
                                                <p>Praesent lacinia ante eget tristique mattis. Nam sollicitudin velit sit amet auctor porta</p>
                                                <small>yesterday</small>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </li> -->

                        
                    </ul>
                </div>
            </div>
        </nav>
    </div>