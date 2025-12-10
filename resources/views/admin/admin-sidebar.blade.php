@section('sidebar')
<style type="text/css">
  .brand-link{
    background-color: #fff;
  }
  .brand-link span {
    color: #21618c;
  }
  .brand-link .brand-image { 
    margin-left: -0.2rem!important; 
  }
  .dataTable > thead > tr > th[class*="sort"]:before,
  .dataTable > thead > tr > th[class*="sort"]:after {
    content: "" !important;
  }
  .sidebar{
    background-color:#f36723;
  }

</style>
<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <a href="{{URL::to('admin/admin-dashboard')}}" class="brand-link">
    <img src="{{url('uploads')}}/mg4u_logo.jpg" alt="MoneyGain4U Logo" class="brand-image img-circle elevation-0" style="">
    <span class="brand-text font-weight-bold" style="color:#f36723;">MoneyGain4U</span>
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <!-- Sidebar user panel (optional) -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <!-- <div class="image">
        <img src="" class="img-circle elevation-2" alt="User Image">
      </div> -->
      <div class="info">
        <a href="https://mg4u.tzisolutions.com/admin/admin-dashboard" class="d-block" style="color:white">Hello {{auth()->user()->name}}</a>
      </div>
    </div>

    <!-- Sidebar Menu -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <li class="nav-item">
          <a href="" class="nav-link" style="font-size: 14px; color:white;">
            <i class="fab fa-dashcube"></i>&nbsp;&nbsp;
            <p>
              Dashboard
            </p>
          </a>
        </li>
       
        <li class="nav-item">
          <a href="#" class="nav-link" style="font-size: 14px; color:white;">
            <i class="fa fa-group"></i>&nbsp;&nbsp;
            <p>
           Master 
            </p>
          </a>
          <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{URL::to('/admin/service-document')}}" class="nav-link" style="font-size: 14px; color:white;">
                  <i class="fa fa-plus"></i>&nbsp;&nbsp;
                  <p>Add Document</p>
                </a>
              </li>
          </ul>
          <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{URL::to('/admin/table-ServiceDocuments')}}" class="nav-link" style="font-size: 14px; color:white;">
                  <i class="fa fa-table"></i>&nbsp;&nbsp;
                  <p> Document List</p>
                </a>
              </li>
          </ul>
          <ul class="nav nav-treeview">
          <li class="nav-item">
          <a href="{{URL::to('/admin/service-type')}}" class="nav-link" style="font-size: 14px; color:white;">
            <i class="fas fa-wrench "></i>&nbsp;&nbsp;
            <p>
      Add Service Type
            </p>
          </a>
        </li>
        </ul>
        <ul class="nav nav-treeview">
          <li class="nav-item">
          <a href="{{URL::to('/admin/service-type-table')}}" class="nav-link" style="font-size: 14px; color:white;">
            <i class="fas fa-table "></i>&nbsp;&nbsp;
            <p>
       Service Type List
            </p>
          </a>
        </li>
        </ul>
          <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{URL::to('/admin/service')}}" class="nav-link" style="font-size: 14px">
                  <i class="fa fa-plus"></i>&nbsp;&nbsp;
                  <p>Add Service</p>
                </a>
              </li>
          </ul>
          <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{URL::to('/admin/table')}}" class="nav-link" style="font-size: 14px">
                  <i class="fa fa-table"></i>&nbsp;&nbsp;
                  <p> Service List</p>
                </a>
              </li>
          </ul>

           <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{URL::to('/admin/add-expert')}}" class="nav-link" style="font-size: 14px">
                  <i class="fa fa-plus"></i>&nbsp;&nbsp;
                  <p>Add Expert</p>
                </a>
              </li>
          </ul>
          <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{URL::to('/admin/expert-list')}}" class="nav-link" style="font-size: 14px">
                  <i class="fa fa-table"></i>&nbsp;&nbsp;
                  <p> Expert List</p>
                </a>
              </li>
          </ul>
          <ul class="nav nav-treeview">
          <li class="nav-item">
          <a href="{{URL::to('/admin/admin-user-registration')}}" class="nav-link" style="font-size: 14px; color:white;">
            <i class="fas fa-registered"></i>&nbsp;&nbsp;
            <p>
       User List
            </p>
          </a>
          </li>
          </ul>
        </li>

        <li class="nav-item">
          <a href="#" class="nav-link" style="font-size: 14px; color:white;">
            <i class="fa fa-list-alt"></i>&nbsp;&nbsp;
            <p>
           Category
            </p>
          </a>
          <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{URL::to('/admin/add-category')}}" class="nav-link" style="font-size: 14px">
                  <i class="fa fa-plus"></i>&nbsp;&nbsp;
                  <p>Add Category</p>
                </a>
              </li>
          </ul>
          <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{URL::to('/admin/category-table')}}" class="nav-link" style="font-size: 14px">
                  <i class="fa fa-table"></i>&nbsp;&nbsp;
                  <p> Category List</p>
                </a>
              </li>
          </ul>
          <!-- <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{URL::to('/admin/service-document')}}" class="nav-link" style="font-size: 14px">
                  <i class="fa fa-table"></i>&nbsp;&nbsp;
                  <p> Add Document</p>
                </a>
              </li>
          </ul> -->
      </li>

      <!-- <li class="nav-item">
          <a href="#" class="nav-link" style="font-size: 14px; color:white;">
            <i class="fa fa-list-alt"></i>&nbsp;&nbsp;
            <p>
           Bid Request
            </p>
          </a>
          <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{URL::to('/admin/bid-request-list')}}" class="nav-link" style="font-size: 14px">
                  <i class="fa fa-plus"></i>&nbsp;&nbsp;
                  <p>Bid Request List</p>
                </a>
              </li>
          </ul>
         
      </li> -->
      <li class="nav-item">
          <a href="{{URL::to('/admin/admin-refferal-manage')}}" class="nav-link" style="font-size: 14px; color:white;">
            <i class="fas fa-bullhorn"></i>&nbsp;&nbsp;
            <p>
        Referral Management
            </p>
          </a>
        </li>
        <li class="nav-item">
         
        </li>
        <li class="nav-item">
          <a href="" class="nav-link" style="font-size: 14px; color:white;">
            <i class="fa fa-wrench"></i>&nbsp;&nbsp;
            <p>
             Service Management
            </p>
          </a>
          <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{URL::to('/admin/')}}" class="nav-link" style="font-size: 14px; color:white;">
                  <i class="fa fa-list-alt"></i>&nbsp;&nbsp;
                  <p>Bid Start</p>
                </a>
              </li>
          </ul>
          <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{URL::to('/admin/bid-request-list')}}" class="nav-link" style="font-size: 14px">
                  <i class="fa fa-plus"></i>&nbsp;&nbsp;
                  <p>Bid Request List</p>
                </a>
              </li>
          </ul>
          <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{URL::to('/admin/job-assign')}}" class="nav-link" style="font-size: 14px; color:white;">
                  <i class="fa fa-list-alt"></i>&nbsp;&nbsp;
                  <p>Job Assign</p>
                </a>
              </li>
          </ul>
          <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{URL::to('/admin/service-document')}}" class="nav-link" style="font-size: 14px; color:white;">
                  <i class="fa fa-list-alt"></i>&nbsp;&nbsp;
                  <p>Job Alloted</p>
                </a>
              </li>
          </ul>
        </li>
        <!-- <li class="nav-item">
          <a href="{{URL::to('/admin/service-type')}}" class="nav-link" style="font-size: 14px; color:white;">
            <i class="fas fa-wrench "></i>&nbsp;&nbsp;
            <p>
      Master For Service Type
            </p>
          </a>
        </li> -->
        <!-- <ul class="nav nav-treeview"> 
            <li class="nav-item">
              <a href="{{URL::to('/admin/service')}}" class="nav-link" style="font-size: 14px">
               <i class="fa fa-location-arrow"></i>&nbsp;&nbsp;
               <p>
                 Manage Service
                 <i class="right fas fa-angle-right"></i>
               </p>
             </a>
             <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{URL::to('/admin/table')}}" class="nav-link" style="font-size: 14px">
                  <i class="fa fa-angle-double-right"></i>&nbsp;&nbsp;
                  <p>Service</p>
                </a>
              </li>
         <li class="nav-item">
          <a href="{{URL::to('/admin/table')}}" class="nav-link" style="font-size: 14px">
            <i class="fa fa-table"></i>&nbsp;&nbsp;
            <p>
              Service Table
            </p>
          </a>
        </li>  
        <li class="nav-item">
          <a href="{{URL::to('/admin/edit{id?}')}}" class="nav-link" style="font-size: 14px">
            <i class="fa fa-edit"></i>&nbsp;&nbsp;
            <p>
             Service Edit
            </p>
          </a>
        </li>  
         <li class="nav-item">
          <a href="#" class="nav-link" style="font-size: 14px">
             <i class="nav-icon fas fa-circle"></i>&nbsp;&nbsp; 
             <i class="fa fa-hdd"></i>&nbsp;&nbsp;
            <p>
              Masters
              <i class="right fas fa-angle-right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview"> 
            <li class="nav-item">
              <a href="#" class="nav-link" style="font-size: 14px">
               <i class="fa fa-location-arrow"></i>&nbsp;&nbsp;
               <p>
                 Unit Master
                 <i class="right fas fa-angle-right"></i>
               </p>
             </a>
             <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{URL::to('create-unit')}}" class="nav-link" style="font-size: 14px">
                  <i class="fa fa-angle-double-right"></i>&nbsp;&nbsp;
                  <p>Create Unit</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{URL::to('all-unit')}}" class="nav-link" style="font-size: 14px">
                  <i class="fa fa-angle-double-right"></i>&nbsp;&nbsp;
                  <p>Show All Unit</p>
                </a>
              </li>
            </ul>
          </li> -->
        </ul>
      </li>
    </ul> 

 <!-- Gift Cards details -->
  </nav>
  <!-- /.sidebar-menu -->
</div>
<!-- /.sidebar -->
</aside>
@endsection('sidebar')