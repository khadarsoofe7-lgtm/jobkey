
<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <!-- Brand Logo -->
    <a href="../index.php" class="brand-link">
        <img src="../dist/img/AdminLTELogo.png"
             alt="AdminLTE Logo"
             class="brand-image img-circle elevation-3"
             style="opacity: .8">

        <span class="brand-text font-weight-light">
            Students Management
        </span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">

        <!-- User Panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="../dist/img/user2-160x160.jpg"
                     class="img-circle elevation-2"
                     alt="User Image">
            </div>

            <div class="info">
                <a href="#" class="d-block">Ust Abdirahmaan AI</a>
            </div>
        </div>

        <!-- Sidebar Search -->
        <div class="form-inline">
            <div class="input-group" data-widget="sidebar-search">
                <input class="form-control form-control-sidebar"
                       type="search"
                       placeholder="Search"
                       aria-label="Search">

                <div class="input-group-append">
                    <button class="btn btn-sidebar">
                        <i class="fas fa-search fa-fw"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                role="menu"
                data-accordion="false">

                <!-- Students -->
                <li class="nav-item has-treeview">

                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-user-graduate"></i>

                        <p>
                            Students
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">

                        <!-- Create Students -->
                        <li class="nav-item">
                            <a href="../Students/RegistrationFrom.php"
                               class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Create Students</p>
                            </a>
                        </li>

                        <!-- Students List -->
                        <li class="nav-item">
                            <a href="../Students/StudentsList.php"
                               class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Students List</p>
                            </a>
                        </li>

                    </ul>
                </li>

                <!-- Widgets -->
                <li class="nav-item">
                    <a href="../widgets.html" class="nav-link">
                        <i class="nav-icon fas fa-th"></i>

                        <p>
                            Widgets
                            <span class="right badge badge-danger">
                                New
                            </span>
                        </p>
                    </a>
                </li>

            </ul>
        </nav>

    </div>
</aside>
