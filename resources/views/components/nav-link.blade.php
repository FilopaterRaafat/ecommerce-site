     @props(['route','lable','method'])
     <!-- <li class="nav-item {{ request()->routeIs('home') ? 'active' : ''}}">
                <a class="nav-link" href="{{route('home')}}">Home
                </a> 
              </li>  -->
     @empty($method)
     <li @class(['nav-item','active'=> request()->routeIs($route)])>
             <a class="nav-link" href="{{route($route)}}">{{ $lable }}</a>
     </li>
     @else
     <li @class(['nav-item'])>
             <form class="form-inline my-2 my-lg-0" method="post" action="{{ route($route) }}">
                     @csrf
                     @method($method)
                     <a class="nav-link" onclick="this.parentElement.submit()" style="cursor: pointer;">{{ $lable }}</a>
             </form>
     </li>

     @endempty