<ul class="uk-nav uk-nav-default"  uk-nav>
    @if(Auth::user()->hasRole('admin'))
    <li class="uk-parent">
        <a href="#">Users</a>
        <ul class="uk-nav-sub">
            <li><a href="{{route('admin.users.index')}}">Manage</a></li>
        </ul>
    </li>
        <li class="uk-parent">
            <a href="#">Articles</a>
            <ul class="uk-nav-sub">
                <li><a href="{{route('admin.articles-new')}}">Write a new article</a></li>
                <li><a href="{{route('admin.articles-manage')}}">Manage Articles</a></li>
                <li><a href="{{route('admin.articles-comments')}}">Manage Comments</a></li>
                <li><a href="{{route('admin.articles-categories')}}">Manage Categories</a></li>
            </ul>
        </li>
        <li class="uk-parent">
            <a href="#">Image gallery</a>
            <ul class="uk-nav-sub">
                <li><a href="{{route('admin.images-upload')}}">Upload images</a></li>
                <li><a href="{{route('admin.images-gallery')}}">Manage galleries</a></li>
                <li><a href="{{route('admin.images-albums')}}">Manage albums</a></li>
                <li><a href="{{route('admin.images-settings')}}">Gallery settings</a></li>
            </ul>
        </li>

        <li class="uk-parent">
            <a href="#">Widgets</a>
            <ul class="uk-nav-sub">
                <li><a href="{{route('admin.widgets-tabs')}}">Tabs</a></li>
                <li><a href="{{route('admin.widgets-carousel')}}">Carousel</a></li>
                <li><a href="{{route('admin.widgets-modals')}}">Modals</a></li>
                <li><a href="{{route('admin.widgets-popups')}}">Confirm boxes</a></li>
                <li><a href="{{route('admin.widgets-charts')}}">Charts</a></li>
            </ul>
        </li>
        <li class="uk-parent">
            <a href="#">Events calendar</a>
            <ul class="uk-nav-sub">
                <li><a href="{{route('admin.events-calendar')}}">Calendar overview</a></li>
                <li><a href="{{route('admin.events-event')}}">Add a new event</a></li>
                <li><a href="{{route('admin.events-appointments')}}">Appointments</a></li>
            </ul>
        </li>

        <li class="uk-parent">
            <a href="#">Elements</a>
            <ul class="uk-nav-sub">
                <li><a href="{{route('admin.elements-buttons')}}">Buttons</a></li>
                <li><a href="{{route('admin.elements-badges')}}">Labels & Badges</a></li>
                <li><a href="{{route('admin.elements-cards')}}">Cards and panels</a></li>
                <li><a href="{{route('admin.elements-icons')}}">Icons</a></li>
                <li><a href="{{route('admin.elements-navs')}}">Navigation menus</a></li>
                <li><a href="{{route('admin.elements-alerts')}}">Alerts</a></li>
            </ul>
        </li>
        <li class="uk-nav-header">Header</li>
        <li><a href="#"><span class="uk-margin-small-right" uk-icon="icon: table"></span> Item</a></li>
        <li><a href="#"><span class="uk-margin-small-right" uk-icon="icon: thumbnails"></span> Item</a></li>
        <li class="uk-nav-divider"></li>
        <li><a href="#"><span class="uk-margin-small-right" uk-icon="icon: trash"></span> Item</a></li>
    @elseif(Auth::user()->hasRole('author'))
    <li class="uk-nav-header">Manage</li>
    <li><a href="{{route('author.business.index')}}"><span class="uk-margin-small-right" uk-icon="icon: table"></span> Business</a></li>
    <li><a href="{{route('author.member.index')}}"><span class="uk-margin-small-right" uk-icon="icon: users"></span> Member</a></li>
    <li><a href="{{route('author.notification.index')}}"><span class="uk-margin-small-right" uk-icon="icon: phone"></span> Notification</a></li>
   <!-- <li class="uk-nav-divider"></li>
    <li class="uk-nav-header">Report</li>
    <li><a href="#"><span class="uk-margin-small-right" uk-icon="icon: table"></span> Business</a></li>
    <li><a href="#"><span class="uk-margin-small-right" uk-icon="icon: thumbnails"></span> Member</a></li>
    <li><a href="#"><span class="uk-margin-small-right" uk-icon="icon: trash"></span> Notification</a></li> -->
    @endif
    <li class="uk-nav-divider"></li>
    <li class="uk-nav-header">Lists</li>
    <li><a href="{{route('author.industry.index')}}"><span class="uk-margin-small-right" uk-icon="icon: table"></span> Industry</a></li>
    <li><a href="{{route('author.sector.index')}}"><span class="uk-margin-small-right" uk-icon="icon: table"></span> Sector</a></li>
    <li><a href="{{route('author.type.index')}}"><span class="uk-margin-small-right" uk-icon="icon: table"></span> Type</a></li>
    <li class="uk-nav-divider"></li>
    <li class="uk-nav-header">Profile</li>
    <li>
        <a class="dropdown-item" href="{{ route('logout') }}"
            onclick="event.preventDefault();
            document.getElementById('logout-form').submit();">
            <span class="uk-margin-small-right" uk-icon="icon: sign-out"></span>{{ __('Sign out') }}
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </li>
</ul>
