  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('dashboard') ? '' : 'collapsed' }}" href="{{ route('dashboard') }}">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li><!-- End Dashboard Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#components-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-menu-button-wide"></i><span>Master</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="components-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
         <li>
         <a href="{{ route('master.index') }}">
             <i class="bi bi-circle"></i>
             <span>Master Transactions</span>
         </a>
          <a href="{{ route('client.index') }}">
             <i class="bi bi-circle"></i>
             <span>Client</span>
         </a>

          <a href="{{ route('team.index') }}">
             <i class="bi bi-circle"></i>
             <span>Team</span>
         </a>
          <a href="{{ route('member.index') }}">
             <i class="bi bi-circle"></i>
             <span>Member</span>
         </a>
          <a href="{{ route('technology.index') }}">
             <i class="bi bi-circle"></i>
             <span>Technology</span>
         </a>
</li>
        </ul>
      </li><!-- End Components Nav -->

      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('project.*') ? '' : 'collapsed' }}" href="{{ route('project.index') }}">
          <i class="bi bi-folder"></i>
          <span>Projects</span>
        </a>
      </li><!-- End Projects Nav -->

      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('blank') ? '' : 'collapsed' }}" href="{{ route('blank') }}">
          <i class="bi bi-file-earmark"></i>
          <span>Blank</span>
        </a>
      </li><!-- End Blank Page Nav -->

    </ul>

  </aside><!-- End Sidebar-->