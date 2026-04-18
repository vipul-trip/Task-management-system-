<div class="left-side-menu">
    <div class="h-100" data-simplebar>
        <div id="sidebar-menu">
            <ul id="side-menu">
                @foreach(getRoles() as $role)
                <li>
                    <a href="#{{$role->name}}" data-bs-toggle="collapse">
                        <i data-feather={{$role->icon}}></i>
                        <span> {{$role->name}} </span>
                        <span class="menu-arrow"></span>
                    </a> 
                    <div class="collapse" id="{{$role->name}}">
                        <ul class="nav-second-level">
                            @foreach($role->roleMenus  as $menu)
                            <li>
                                <a href="{{route($menu->route)}}">{{$menu->name}}</a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </li>
                @endforeach
            </ul>
        </div>
        <div class="clearfix"></div>
    </div>
</div>