
    <div class="uk-navbar-left">
        <a class=" uk-navbar-brand" href="/">
            <img class="uk-responsive-height" src="{{asset('public/img/logo.png')}}">
        </a>
    </div>
    <div class="uk-navbar-right">
        <div class="uk-navbar-item uk-icon-color">
            <a href="#second-menu" class="uk-link-reset" uk-toggle><i uk-icon="icon:menu; ratio:2;"></i></a>
        </div>
        <div id="second-menu" class="uk-modal-full" uk-modal>
            <div class="uk-modal-dialog">
                <button class="uk-modal-close-full uk-close-large" type="button" uk-close></button>
                <div class="uk-height-viewport uk-flex uk-flex-middle uk-flex-center uk-animation-slide-top">
                    <div>
                        <a class=" uk-navbar-brand" href="/">
                        <img class="uk-responsive-height" src="{{asset('public/img/logo.png')}}">
                        </a>
                        <hr />
                        <ul class="uk-nav uk-nav-primary uk-nav-parent-icon" uk-nav>
                            <li class=" uk-active" >
                                <a class="uk-menu-item-middle" href="{{route('welcome')}}">
                                    <i class="uk-margin-small-right" uk-icon="icon:home; ratio: 1.5"></i>
                                    Home
                                </a>
                            </li>
                            <li class="" >
                                <a class="uk-menu-item-middle" href="{{route('login')}}">
                                    <i class="uk-margin-small-right" uk-icon="icon:pencil; ratio: 1.5"></i>
                                    login
                                </a>
                            </li>
                            <!-- <li class="" >
                                <a class="uk-menu-item-middle" href="/legal-details">
                                    <i class="uk-margin-small-right" uk-icon="icon:info; ratio: 1.5"></i>
                                    Legal details
                                </a>
                            </li> -->
                            <li class="" >
                                <a class="uk-menu-item-middle" href="/privacy-policy">
                                    <i class="uk-margin-small-right" uk-icon="icon:lock; ratio: 1.5"></i>
                                    Privacy Policy
                                </a>
                            </li>
                            <li class=" " >
                                <a class="uk-menu-item-middle" href="/terms-conditions">
                                    <i class="uk-margin-small-right" uk-icon="icon:info; ratio: 1.5"></i>
                                    Terms and Conditions
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

