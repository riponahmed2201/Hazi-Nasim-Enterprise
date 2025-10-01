 <div class="main-nav">
     <!-- Sidebar Logo -->
     <div class="logo-box">
         <a href="/dashboard" class="logo-dark">
             <img src="{{ asset('assets/images/logo-sm.png') }}" class="logo-sm" alt="logo sm">
             <img src="{{ asset('assets/images/logo-dark.png') }}" class="logo-lg" alt="logo dark">
         </a>

         <a href="/dashboard" class="logo-light">
             <img src="{{ asset('assets/images/logo-sm.png') }}" class="logo-sm" alt="logo sm">
             <img src="{{ asset('assets/images/logo-light.png') }}" class="logo-lg" alt="logo light">
         </a>
     </div>

     <!-- Menu Toggle Button (sm-hover) -->
     <button type="button" class="button-sm-hover" aria-label="Show Full Sidebar">
         <i class="ri-menu-2-line fs-24 button-sm-hover-icon"></i>
     </button>

     <div class="scrollbar" data-simplebar>

         <ul class="navbar-nav" id="navbar-nav">

             <li class="menu-title">Dashboard</li>

             <li class="nav-item">
                 <a class="nav-link" href="/dashboard">
                     <span class="nav-icon">
                         <i class="ri-home-office-line"></i>
                     </span>
                     <span class="nav-text">Dashboard</span>
                 </a>
             </li>

             <li class="menu-title">Customer Management</li>

             <li class="nav-item">
                 <a class="nav-link" href="/customers/create">
                     <span class="nav-icon">
                         <i class="ri-group-line"></i>
                     </span>
                     <span class="nav-text">Add New Customer</span>
                 </a>
             </li>

             <li class="nav-item">
                 <a class="nav-link" href="/customers">
                     <span class="nav-icon">
                         <i class="ri-contacts-book-3-line"></i>
                     </span>
                     <span class="nav-text">Customers</span>
                 </a>
             </li>

             <li class="menu-title">Transaction Management</li>

             <li class="nav-item">
                 <a class="nav-link" href="/transactions/create">
                     <span class="nav-icon">
                         <i class="ri-home-office-line"></i>
                     </span>
                     <span class="nav-text">Add New Transaction</span>
                 </a>
             </li>

             <li class="nav-item">
                 <a class="nav-link" href="/transactions">
                     <span class="nav-icon">
                         <i class="ri-arrow-left-right-line"></i>
                     </span>
                     <span class="nav-text">Transactions</span>
                 </a>
             </li>
         </ul>
     </div>
 </div>
