@extends('layouts.front')

@section('content')
<header class="uk-section-default uk-preserve-color " >
    <div class="uk-position-relative">
        <main class=" uk-height-viewport " uk-height-viewport="expand:true">
        <div class="uk-position-relative uk-visible-toggle uk-light hero-slideshow" uk-slideshow="autoplay: true; animation: push; ratio: 16:9;">
        <ul class="uk-slideshow-items uk-resize" uk-height-viewport="min-height: 100vh">
        <li>
            <img src="{{asset('public/img/be-noticed.jpg')}}" alt="Be Noticed" width="auto" uk-height-viewport="min-height: 100vh" uk-cover>
            <div class="uk-position-center uk-position-small uk-text-center">
                <h2 uk-slideshow-parallax="y: -50,0,0; opacity: 1,1,0">Don't get left behind - become a member today.</h2>
                <p uk-slideshow-parallax="y: 50,0,0; opacity: 1,1,0"><a class="uk-button uk-width-1-1 uk-button-large uk-button-secondary" href="http://www.bkcob.co.za/join-the-chamber/" target="_blank" role="button">Sign up today</a></p>
            </div>
        </li>
        <li>
            <div class="uk-position-cover">
            <img src="{{asset('public/img/finger.jpg')}}" alt="Dark" uk-height-viewport="min-height: 100vh" uk-cover>	</div>
            <div class="uk-position-center uk-position-small uk-text-center">
                <h2 uk-slideshow-parallax="y: -50,0,0; opacity: 1,1,0">We Are the voice of Business.</h2>
                <p uk-slideshow-parallax="y: 50,0,0; opacity: 1,1,0"><a class="uk-button uk-width-1-1 uk-button-large uk-button-primary" href="http://www.bkcob.co.za/join-the-chamber/" target="_blank" role="button">Join The Chamber</a></p>
            </div>
        </li>
        <li>
            <img src="{{asset('public/img/be-noticed.jpg')}}" alt="Light" uk-height-viewport="min-height: 100vh" uk-cover>
            <div class="uk-position-center uk-position-small uk-text-center">
                <h2 uk-slideshow-parallax="y: -50,0,0; opacity: 1,1,0">Advertise Your Business Here.</h2>
                <p uk-slideshow-parallax="y: 50,0,0; opacity: 1,1,0"><a class="uk-button uk-width-1-1 uk-button-large uk-button-danger" href="http://www.bkcob.co.za/contact/" target="_blank" rel="nofollow" role="button">Sign up today</a></p>
            </div>
        </li>
        </ul>
	<div class="texture-overlay-hero"></div>
    <div class="uk-light">
        <a class="uk-position-center-left uk-position-small uk-hidden-hover uk-slidenav-large" href="#" uk-slidenav-previous uk-slideshow-item="previous"></a>
        <a class="uk-position-center-right uk-position-small uk-hidden-hover uk-slidenav-large" href="#" uk-slidenav-next uk-slideshow-item="next"></a>
    </div>

    <div class="uk-position-bottom-center uk-position-small">
        <ul class="uk-dotnav">
            <li uk-slideshow-item="0"><a href="#">Item 1</a></li>
            <li uk-slideshow-item="1"><a href="#">Item 2</a></li>
            <li uk-slideshow-item="2"><a href="#">Item 3</a></li>
        </ul>
    </div>

</div>
</main>

      <div class="uk-position-top uk-section uk-container">
        <nav class="uk-navbar-container uk-navbar-transparent" uk-navbar>
            @include('partials.nav-menu')
        </nav>
      </div>
    </div>
    </header>
    @include('partials.nav-offcanvas')



  <div class="uk-section uk-section-muted  uk-light 1 " style="display: none" >

    <div class="uk-container">


      <div class="uk-grid-match uk-child-width-1-3@m uk-features" uk-scrollspy="cls:uk-animation-slide-bottom-medium; delay: 250; repeat: true" uk-grid uk-height-match="target: > div > .uk-card" uk-margin-medium>

            <div>
                        <div class="uk-card uk-card-default uk-card-body">
                        <div class="feature-icon uk-text-center uk-container-center">
                            <span class="uk-margin-small-right" uk-icon="icon: desktop; ratio: 3.5"></span>
                        </div>
                        <div class="feature-content">
                            <h2>Responsive</h2>
                            <p>Built using HTML5/CSS3 and VueJS, and built using one of the world's most powerful CSS frameworks available, UIKit Version 3.</p>
                            <a class="uk-button uk-button-primary" href="#modal-responsive" uk-toggle>Read More</a>
                        </div>
                    </div>
            </div>
                    <!-- This is the Full Screen modal. -->
                    <div id="modal-responsive" class="uk-modal-full" uk-modal>
                        <div class="uk-modal-dialog">
                            <button class="uk-modal-close-full uk-close-large" type="button" uk-close></button>
                            <div class="uk-grid-collapse uk-child-width-1-2@s uk-flex-middle" uk-grid>
                                <div class="uk-background-cover" style="background-image: url('{{asset('img/responsive.jpg')}}');" uk-height-viewport></div>
                                <div class="uk-padding-large">
                                    <h2>Responsive Web Design</h2>
                                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
                                </div>
                            </div>
                        </div>
                    </div>
            <div>
                    <div class="uk-card uk-card-default uk-card-body">
                        <div class="feature-icon uk-text-center uk-container-center">
                            <span class="uk-margin-small-right" uk-icon="icon: bolt; ratio: 3.5"></span>
                        </div>
                        <div class="feature-content">
                            <h2>Multi-Purpose</h2>
                            <p>Perfect Theme if you run your own start-up, product or service. UI3kitify can showcase your business converting your visits to income.</p>
                            <button class="uk-button uk-button-primary" type="button" uk-toggle="target: #modal-multi-purpose">Read More</button>
                        </div>
                    </div>
                    <!-- This is the modal with the default close button -->
                    <div id="modal-multi-purpose" uk-modal>
                        <div class="uk-modal-dialog uk-modal-body">
                            <button class="uk-modal-close-default" type="button" uk-close></button>
                            <h2 class="uk-modal-title">Multi-Purpose</h2>
                            <p>Perfect Theme if you run your own start-up, product or service. UI3kitify can showcase your business converting your visits to income.

This Theme comes with fancy one pager as home screen and offer simple stylish blog layout for multi-purpose setup.

Handcrafted, extendable as it is based on UIKit - A lightweight and modular front-end framework. When simplicity and usability aided by design for your personal needs..</p>
                        </div>
                    </div>
            </div>
            <div>
                        <div class="uk-card uk-card-default uk-card-body">
                            <div class="feature-icon uk-text-center uk-container-center">
                            <span class="uk-margin-small-right" uk-icon="icon: heart; ratio: 3.5"></span>
                            </div>
                            <div class="feature-content">
                                <h2>Absolutely Free</h2>
                                <p>As always, download UI3kitify exclusively for free. If you love UI3kitify and want to thank me, simply donate me a beer or two.</p>
                                <a href="https://pagekit.com/marketplace/package/fosphatic/ui3kitify" class="uk-button uk-button-primary" target="_blank">Read More</a>
                            </div>
                        </div>
                        <!-- This is the modal with the default close button -->
                        <div id="modal-begeisterung" uk-modal>
                            <div class="uk-modal-dialog uk-modal-body">
                                <button class="uk-modal-close-default" type="button" uk-close></button>
                                <h2 class="uk-modal-title">Begeisterung</h2>
                                <p>Die technischen Systeme, egal ob es sich um eine Hardware-, oder Software-Lösung handelt, sind in den letzten Jahren deutlich komplexer geworden.</p><p>Zum Glück nur in ihrem Kern, aber nicht bei der Handhabung!</p><p>Wenn man früher noch von Hand eine Netzwerkdokumentation erstellen musste, so ist es heutzutage Möglich immer eine aktuelle Dokumentation zu haben, und den Löwenteil der Arbeit dabei die Software erledigen zu lassen.</p><p>Eine Homepage komplett von Hand zu erstellen, denkt spätestens seit Joomla, Wordpress und Co. kaum einer drüber nach. Besonders, weil eben die CMS Systeme viele Vorteile bieten! Allerdings sind heutzutage alternative Systeme, wie zum Beispiel Flatfile CMS Systeme sowie GRAV, die bei Millionen von Nutzern für Begeisterung sorgen.</p>
                            </div>
                        </div>
            </div>
	</div>


    </div>

  </div>


<div class="uk-container uk-section-small" style="display: none">
    <article class="uk-article">


        <h1>
        Welcome to UI3Kitify
    </h1>
    <p>Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod. Tempor incididunt ut labore et dolore magna aliqua ut enim. Ad minim veniam quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea. Commodo consequat duis aute irure dolor in reprehenderit in voluptate velit. Esse cillum dolore eu fugiat nulla pariatur excepteur sint occaecat cupidatat non.</p>
    <p>Proident sunt in culpa qui officia deserunt mollit anim id est laborum sed ut perspiciatis unde omnis iste natus error sit. Voluptatem accusantium doloremque laudantium totam rem aperiam eaque ipsa quae ab illo inventore veritatis et. Quasi architecto beatae vitae dicta sunt explicabo nemo enim ipsam voluptatem quia voluptas. Sit aspernatur aut odit aut fugit sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt neque porro quisquam est qui dolorem. Ipsum quia dolor sit amet consectetur adipisci.</p>
    <p>Velit sed quia non numquam eius modi tempora incidunt ut. Labore et dolore magnam aliquam quaerat voluptatem ut enim ad minima veniam quis nostrum exercitationem ullam. Corporis suscipit laboriosam nisi ut aliquid ex ea commodi consequatur quis autem vel eum iure reprehenderit. Qui in ea voluptate velit esse quam nihil molestiae consequatur vel. Illum qui dolorem eum fugiat quo voluptas nulla pariatur. At vero eos et accusamus et.</p>
    <p>Iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque. Corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident similique sunt in culpa qui. Officia deserunt mollitia animi id est laborum et dolorum fuga et harum quidem.</p>
    <p>Rerum facilis est et expedita distinctio nam libero tempore cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod maxime placeat facere possimus. Omnis voluptas assumenda est omnis dolor repellendus temporibus autem quibusdam et aut officiis debitis. Aut rerum necessitatibus saepe eveniet ut et voluptates repudiandae sint? Et molestiae non recusandae itaque earum.</p>
    </article>
</div>

<section class="showcase" style="background: url('{{asset('img/showcase-bg-fixed-01.jpg')}}') no-repeat center center fixed; display: none;">
  <div class="showcase-wrap">
    <div class="texture-overlay-showcase"></div>
    <div class="uk-container">
      <div class="uk-child-width-1-2 uk-grid">
        <div class="uk-width-1-2">
          <div class="device wp3">
          <img src="{{asset('public/img/iphone-skeleton.png')}}" alt="iphone-skeleton" uk-scrollspy="cls: uk-animation-slide-top; delay: 500; repeat: true"></img>
              <div class="device-content">
              <div class="showcase-slider">
              <div class="uk-position-relative uk-visible-toggle uk-light" uk-scrollspy="cls:uk-animation-fade; delay: 1200; repeat: true" uk-slideshow="min-width: 247px; max-width: 247px; min-height: 445; max-height: 445; height:445; autoplay: true; pause-on-hover: false">
                <ul class="uk-slideshow-items">
                <li>
                <img src="{{asset('public/img/screen1.jpg')}}" alt="UIKit3" device-content>
                </li>
                <li>
               <img src="{{asset('public/img/screen2.jpg')}}" alt="HTML5" height="445px" device-content>
                </li>
                <li>
                <img src="{{asset('public/img/screen3.jpg')}}" alt="October CMS" min-height="445px" device-content>
                </li>
                </ul>
                <div class="uk-position-bottom-center uk-position-small">
                <ul class="uk-dotnav">
                    <li uk-slideshow-item="0"><a href="#">Item 1</a></li>
                    <li uk-slideshow-item="1"><a href="#">Item 2</a></li>
                    <li uk-slideshow-item="2"><a href="#">Item 3</a></li>
                    </ul>
                </div>
               </div>

              </div>
            </div>
          </div>
        </div>

        <div class="uk-width-expand@s uk-width-1-2@s showcase-text-wrapper uk-contrast uk-visible@s" uk-scrollspy="cls: uk-animation-slide-right; repeat: true">
        <h2>Showcase your Product or Service</h2>
        <blockquote>
        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed a lorem quis neque interdum consequat ut sed sem. Duis quis tempor nunc. Interdum et malesuada fames ac ante ipsum primis in faucibus.
        </blockquote>
        <blockquote class="team-quote">
        <div class="avatar"><img class="uk-border-circle" src="{{asset('public/img/avatar.jpg')}}" alt=""></div>
        <p>"Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed a lorem quis neque interdum consequat ut sed sem. Duis quis tempor nunc." - Fosphatic Duke</p>
        </blockquote>
      </div>
    </div>
  </div>
</div>
</section>


<div class="uk-section uk-section-primary   1 " style="display: none" >

    <div class="uk-container">


      <section class="features-list uk-section uk-section-primary uk-preserve-color" id="projects">
    <div class="uk-container">
       <div class="projects-slider" uk-slider="center: true; autoplay: true; pause-on-hover: false" uk-scrollspy="cls:uk-animation-slide-bottom-medium; delay: 250; repeat: true">
       <div class="projects-title uk-text-center uk-contrast"><h2>Our most recent work</h2>
       </div>

    <div class="uk-position-relative uk-visible-toggle uk-light">
     <div class="uk-slider-container uk-light">

        <ul class="uk-slider-items uk-child-width-1-2@s uk-grid">
            <li>
                <div class="uk-card uk-card-default">
                    <div class="uk-card-media-top">
                        <div class="texture-overlay-hero" style="background-image: url('{{asset('public/img/grid.png')}}');"></div>
                        <img src="{{asset('public/img/project1.jpg')}}" alt="">
                    </div>
                    <div class="uk-card-body">
                        <h3 class="uk-card-title">Headline</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt.</p>
                    </div>
                </div>
            </li>
            <li>
                <div class="uk-card uk-card-default">
                    <div class="texture-overlay-hero"></div>
                    <div class="uk-card-media-top">
                        <img src="{{asset('public/img/project2.jpg')}}" alt="">
                    </div>
                    <div class="uk-card-body">
                        <h3 class="uk-card-title">Headline</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt.</p>
                    </div>
                </div>
            </li>
            <li>
                <div class="uk-card uk-card-default">
                    <div class="texture-overlay-hero"></div>
                    <div class="uk-card-media-top">
                        <img src="{{asset('public/img/project3.jpg')}}" alt="">
                    </div>
                    <div class="uk-card-body">
                        <h3 class="uk-card-title">Headline</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt.</p>
                    </div>
                </div>
            </li>
            <li>
                <div class="uk-card uk-card-default">
                    <div class="texture-overlay-hero"></div>
                    <div class="uk-card-media-top">
                        <img src="{{asset('public/img/project4.jpg')}}" alt="">
                    </div>
                    <div class="uk-card-body">
                        <h3 class="uk-card-title">Headline</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt.</p>
                    </div>
                </div>
            </li>
            <li>
                <div class="uk-card uk-card-default">
                    <div class="texture-overlay-hero"></div>
                    <div class="uk-card-media-top">
                        <img src="{{asset('public/img/project5.jpg')}}" alt="">
                    </div>
                    <div class="uk-card-body">
                        <h3 class="uk-card-title">Headline</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt.</p>
                    </div>
                </div>
            </li>
        </ul>
    </div>
        <a class="uk-position-center-left-out uk-position-large uk-slidenav-large uk-visible@l" href="#" uk-slidenav-previous uk-slider-item="previous"></a>
        <a class="uk-position-center-right-out uk-position-large uk-slidenav-large uk-visible@l" href="#" uk-slidenav-next uk-slider-item="next"></a>
        <a class="uk-position-center-left uk-position-large uk-slidenav-large uk-visible@s uk-hidden@l" href="#" uk-slidenav-previous uk-slider-item="previous"></a>
        <a class="uk-position-center-right uk-position-large uk-slidenav-large uk-visible@s uk-hidden@l" href="#" uk-slidenav-next uk-slider-item="next"></a>

    </div>

    <ul class="uk-slider-nav uk-dotnav uk-flex-center uk-margin"></ul>

</div>
    </div>
</section>
    </div>

</div>


<div class="uk-section uk-section-primary   1 " style="display: none" >

    <div class="uk-container">


      <section class="features-list uk-section uk-section-primary uk-preserve-color" id="team">
    <div class="uk-container">
       <div class="team-slider" uk-slider="center: true; autoplay: true; pause-on-hover: false" uk-scrollspy="cls:uk-animation-slide-bottom-medium; delay: 450; repeat: true">
       <div class="team-title uk-text-center uk-contrast"><h2>Our Team</h2>
       </div>

    <div class="uk-position-relative uk-visible-toggle uk-light">
     <div class="uk-slider-container uk-light">

        <ul class="uk-slider-items uk-child-width-1-2@s uk-grid">
            <!-- Card Content -->
            <li>
                <div class="uk-card uk-card-default">
                    <div class="uk-card-media-top">
                        <!-- Hover Anchor -->
                        <figure class="tm-overlay tm-overlay-hover tm-overlay-uikitify">
                            <!-- Card Image -->
                            <img src="{{asset('public/img/team1.jpg')}}" alt="">
                            <!-- Hover Content -->
                             <div class="uk-position-center">
                                <span uk-overlay-icon></span>
                             </div>
                             <div class="tm-overlay-panel tm-overlay-background uk-overlay-fade"></div>
                                 <div class="tm-overlay-panel tm-animation-hover tm-ignore">
                                     <div>
                                         <div class="uk-margin-small uk-animation-slide-bottom">
                                             <h3 class="uk-margin uk-visible@l">Slogan:</h3>
                                             <p class="uk-text-large uk-text-contrast uk-visible@l"><i>"Get the most out of your day by organizing your tasks."</i></p>
                                             <div class="details uk-margin-small@s uk-margin@m">
                                                 <div class="tm-divider-icon uk-margin-small@s uk-margin-medium-top@m"></div>
                                                     <div class="social uk-position-relative uk-position-bottom-center uk-margin-top">
                                                          <a href="" class="uk-icon-link uk-margin-small-right uk-border-rounded" uk-icon="icon: xing; ratio: 2.5;"></a>
                                                          <a href="" class="uk-icon-link uk-margin-small-right uk-border-rounded" uk-icon="icon: google-plus; ratio: 2.5;"></a>
                                                          <a href="" class="uk-icon-link uk-margin-small-right uk-border-rounded" uk-icon="icon: github-alt; ratio: 2.5;"></a>
                                                     </div>
                                                     <hr class="uk-margin-medium-top@m">

                                             </div>
                                          </div>
                                          <div class="uk-grid uk-grid-small uk-margin uk-animation-slide-bottom" data-uk-grid-margin=""></div>
                                     </div>
                                 </div>
                         </figure>

                    </div>

                    <div class="uk-card-body">
                        <h3 class="uk-card-title">Max Mustermann, CEO</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt.</p>
                    </div>
                </div>
            </li>

            <li>
                <div class="uk-card uk-card-default">

                    <div class="uk-card-media-top">
                        <!-- Hover Anchor -->
                        <figure class="tm-overlay tm-overlay-hover tm-overlay-uikitify">
                        <!-- Card Image -->
                        <img src="{{asset('public/img/team2.jpg')}}" alt="">
                        <!-- Hover Content -->
                        <div class="uk-position-center">
                            <span uk-overlay-icon></span>
                        </div>
                            <div class="tm-overlay-panel tm-overlay-background uk-overlay-fade"></div>
                                <div class="tm-overlay-panel tm-animation-hover tm-ignore">
                                    <div>
                                        <div class="uk-margin-small uk-animation-slide-bottom">
                                        <h3 class="uk-margin uk-visible@l">Slogan:</h3>
                                        <p class="uk-text-large uk-text-contrast uk-visible@l"><i>"Houston, we have a problem. Better call Tech Nick."</i></p>
                                            <div class="details uk-margin-small@s uk-margin@m">
                                                 <div class="tm-divider-icon uk-margin-small@s uk-margin-medium-top@m"></div>
                                                   <div class="social uk-position-relative uk-position-bottom-center uk-margin-top">
                                                      <a href="" class="uk-icon-link uk-margin-small-right uk-border-rounded" uk-icon="icon: xing; ratio: 2.5;"></a>
                                                      <a href="" class="uk-icon-link uk-margin-small-right uk-border-rounded" uk-icon="icon: google-plus; ratio: 2.5;"></a>
                                                      <a href="" class="uk-icon-link uk-margin-small-right uk-border-rounded" uk-icon="icon: github-alt; ratio: 2.5;"></a>
                                                   </div>
                                                   <hr class="uk-margin-medium-top">

                                            </div>
                                        </div>
                                            <div class="uk-grid uk-grid-small uk-margin uk-animation-slide-bottom" data-uk-grid-margin=""></div>
                                    </div>
                                </div>
                        </figure>
                    </div>
                    <div class="uk-card-body">
                        <h3 class="uk-card-title">Tech Nick, CTO</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt.</p>
                    </div>

                </div>
            </li>

            <li>
                <div class="uk-card uk-card-default">

                    <div class="uk-card-media-top">
                         <!-- Hover Anchor -->
                        <figure class="tm-overlay tm-overlay-hover tm-overlay-uikitify">
                        <!-- Card Image -->
                        <img src="{{asset('public/img/team3.jpg')}}" alt="">
                        <!-- Hover Content -->
                        <div class="uk-position-center">
                            <span uk-overlay-icon></span>
                        </div>
                            <div class="tm-overlay-panel tm-overlay-background uk-overlay-fade"></div>
                                <div class="tm-overlay-panel tm-animation-hover tm-ignore">
                                    <div>
                                        <div class="uk-margin-small uk-animation-slide-bottom">
                                        <h3 class="uk-margin uk-visible@l">Slogan:</h3>
                                        <p class="uk-text-large uk-text-contrast uk-visible@l"><i>"I would change the world, but i need the source code."</i></p>
                                            <div class="details uk-margin-small@s uk-margin@m">
                                                 <div class="tm-divider-icon uk-margin-small@s uk-margin-medium-top@m"></div>
                                                   <div class="social uk-position-relative uk-position-bottom-center uk-margin-top">
                                                      <a href="" class="uk-icon-link uk-margin-small-right uk-border-rounded" uk-icon="icon: xing; ratio: 2.5;"></a>
                                                      <a href="" class="uk-icon-link uk-margin-small-right uk-border-rounded" uk-icon="icon: google-plus; ratio: 2.5;"></a>
                                                      <a href="" class="uk-icon-link uk-margin-small-right uk-border-rounded" uk-icon="icon: github-alt; ratio: 2.5;"></a>
                                                   </div>
                                                   <hr class="uk-margin-medium-top">

                                            </div>
                                        </div>
                                            <div class="uk-grid uk-grid-small uk-margin uk-animation-slide-bottom" data-uk-grid-margin=""></div>
                                    </div>
                                </div>
                        </figure>
                    </div>
                    <div class="uk-card-body">
                        <h3 class="uk-card-title">Peter Lustig, Developer</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt.</p>
                    </div>
                </div>
            </li>
            <li>
                <div class="uk-card uk-card-default">

                    <div class="uk-card-media-top">
                        <!-- Hover Anchor -->
                        <figure class="tm-overlay tm-overlay-hover tm-overlay-uikitify">
                        <!-- Card Image -->
                        <img src="{{asset('public/img/team4.jpg')}}" alt="">
                        <!-- Hover Content -->
                        <div class="uk-position-center">
                            <span uk-overlay-icon></span>
                        </div>
                            <div class="tm-overlay-panel tm-overlay-background uk-overlay-fade"></div>
                                <div class="tm-overlay-panel tm-animation-hover tm-ignore">
                                    <div>
                                        <div class="uk-margin-small uk-animation-slide-bottom">
                                        <h3 class="uk-margin uk-visible@l">Slogan:</h3>
                                        <p class="uk-text-large uk-text-contrast uk-visible@l"><i>"We reconnect you to what matters most as soon as possible."</i></p>
                                          <div class="details uk-margin-small@s uk-margin@m">
                                                 <div class="tm-divider-icon uk-margin-small@s uk-margin-medium-top@m"></div>
                                                   <div class="social uk-position-relative uk-position-bottom-center uk-margin-top">
                                                      <a href="" class="uk-icon-link uk-margin-small-right uk-border-rounded" uk-icon="icon: xing; ratio: 2.5;"></a>
                                                      <a href="" class="uk-icon-link uk-margin-small-right uk-border-rounded" uk-icon="icon: google-plus; ratio: 2.5;"></a>
                                                      <a href="" class="uk-icon-link uk-margin-small-right uk-border-rounded" uk-icon="icon: github-alt; ratio: 2.5;"></a>
                                                   </div>
                                                   <hr class="uk-margin-medium-top">

                                            </div>
                                        </div>
                                            <div class="uk-grid uk-grid-small uk-margin uk-animation-slide-bottom" data-uk-grid-margin=""></div>
                                    </div>
                                </div>
                        </figure>
                    </div>
                    <div class="uk-card-body">
                        <h3 class="uk-card-title">John Doe, PR</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt.</p>
                    </div>
                </div>
            </li>
            <li>
                <div class="uk-card uk-card-default">

                    <div class="uk-card-media-top">
                         <!-- Hover Anchor -->
                        <figure class="tm-overlay tm-overlay-hover tm-overlay-uikitify">
                        <!-- Card Image -->
                        <img src="{{asset('public/img/team5.jpg')}}" alt="">
                        <!-- Hover Content -->
                        <div class="uk-position-center">
                            <span uk-overlay-icon></span>
                        </div>
                            <div class="tm-overlay-panel tm-overlay-background uk-overlay-fade"></div>
                                <div class="tm-overlay-panel tm-animation-hover tm-ignore">
                                    <div>
                                        <div class="uk-margin-small uk-animation-slide-bottom">
                                        <h3 class="uk-margin uk-visible@l">Slogan:</h3>
                                        <p class="uk-text-large uk-text-contrast uk-visible@l"><i>"Inside of every problem lies an opportunity to help someone out."</i></p>
                                            <div class="details uk-margin-small@s uk-margin@m">
                                                 <div class="tm-divider-icon uk-margin-small@s uk-margin-medium-top@m"></div>
                                                   <div class="social uk-position-relative uk-position-bottom-center uk-margin-top">
                                                      <a href="" class="uk-icon-link uk-margin-small-right uk-border-rounded" uk-icon="icon: xing; ratio: 2.5;"></a>
                                                      <a href="" class="uk-icon-link uk-margin-small-right uk-border-rounded" uk-icon="icon: google-plus; ratio: 2.5;"></a>
                                                      <a href="" class="uk-icon-link uk-margin-small-right uk-border-rounded" uk-icon="icon: github-alt; ratio: 2.5;"></a>
                                                   </div>
                                                   <hr class="uk-margin-medium-top">

                                            </div>
                                        </div>
                                            <div class="uk-grid uk-grid-small uk-margin uk-animation-slide-bottom" data-uk-grid-margin=""></div>
                                    </div>
                                </div>
                        </figure>
                    </div>
                    <div class="uk-card-body">
                        <h3 class="uk-card-title">Jan Kowalski, Helpdesk</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt.</p>
                    </div>
                </div>
            </li>
        </ul>
    </div>
        <a class="uk-position-center-left-out uk-position-large uk-slidenav-large uk-visible@l" href="#" uk-slidenav-previous uk-slider-item="previous"></a>
        <a class="uk-position-center-right-out uk-position-large uk-slidenav-large uk-visible@l" href="#" uk-slidenav-next uk-slider-item="next"></a>
        <a class="uk-position-center-left uk-position-large uk-slidenav-large uk-visible@s uk-hidden@l" href="#" uk-slidenav-previous uk-slider-item="previous"></a>
        <a class="uk-position-center-right uk-position-large uk-slidenav-large uk-visible@s uk-hidden@l" href="#" uk-slidenav-next uk-slider-item="next"></a>

    </div>

    <ul class="uk-slider-nav uk-dotnav uk-flex-center uk-margin"></ul>

</div>
    </div>
</section>
    </div>

</div>


<section class="contact" style="background: url('{{asset('public/img/contact.jpg')}}') no-repeat center center fixed;display: none;">
<div class="contact-wrap">
    <div class="texture-overlay-hero"></div>
    <div class="uk-container">
      <div class="uk-child-width1-1 uk-child-width-1-2@s uk-grid">
        <div class="contact-text-wrapper uk-contrast"  uk-scrollspy="cls:uk-animation-slide-bottom-medium; delay: 350; repeat: true">
        <h2>UIkitify Enterprises</h2>
        <ul class="uk-list uk-contrast uk-text-mod">
            <li class"uk-contrast"><span class="uk-margin-small-right" uk-icon="icon: location; ratio: 2"></span>Alsenstraße 46, 33330 Gütersloh</li>
            <hr class="uk-divider-small" uk-scrollspy="cls:uk-animation-slide-left-medium; delay: 1000; repeat: true">
            <li><span class="uk-margin-small-right" uk-icon="icon: phone; ratio: 2"></span>+49 173 111 222 0</li>
            <hr class="uk-divider-small" uk-scrollspy="cls:uk-animation-slide-left-medium; delay: 1100; repeat: true">
            <li><span class="uk-margin-small-right" uk-icon="icon: mail; ratio: 2"></span> info@uikitify-enterprises.de</li>
            <hr class="uk-divider-small" uk-scrollspy="cls:uk-animation-slide-left-medium; delay: 1200; repeat: true">
            <li><span class="uk-margin-small-right" uk-icon="icon: world; ratio: 2"></span> https://www.uikitify-enterprises.de</li>
        </ul>

        </div>
        <div class="contact-text-wrapper uk-contrast tm-contact-wrapper" uk-scrollspy="cls:uk-animation-slide-bottom-medium; delay: 450; repeat: true">
        <h2>Contact Us</h2>
        <div class="confirm-container">
    <!--This will contain the confirmation when the email is successfully sent-->
</div>

<form class="ContactUsForm uk-grid-large" role="form"
      data-request="contactUIKitify::onMailSent"
      data-request-update="'contactUIKitify::confirm': '.confirm-container'" uk-grid>

    <div class="form-groups">
        <div class="form-group uk-width-1-1@s uk-margin">
            <div class="uk-inline tm-contact-form">
              <span class="uk-form-icon" uk-icon="icon: user"></span>
              <input class="uk-input uk-form-width-large" type="text" class="form-control" value=""  name="name" placeholder="">
            </div>
        </div>
        <div class="form-group uk-width-1-1@s uk-margin">
            <div class="uk-inline tm-contact-form">
              <span class="uk-form-icon" uk-icon="icon: mail"></span>
              <input class="uk-input uk-form-width-large" type="text" class="form-control" value="" name="email" placeholder="">
            </div>
        </div>
        <div class="form-group uk-width-1-1@s uk-margin">
          <div class="uk-inline tm-contact-form">
            <span class="uk-form-icon" uk-icon="icon:  hashtag"></span>
            <input class="uk-input uk-form-width-large" type="text" class="form-control" value="" name="subject" placeholder="">
        </div>
        <div class="form-group uk-width-1-1@s uk-margin">
          <div class="uk-inline tm-contact-form">
            <textarea class="form-control uk-textarea uk-form-width-large" value="" name="body" placeholder="" rows="8"></textarea>
          </div>
        </div>
        <!--Edit this devision to your need for the gdpr compliance of the contact form on your homepage-->
        <div class="form-group uk-width-1-1@s uk-margin">
            <div class="uk-inline tm-contact-form gdpr_agree uk-form-width-large">
            <input class="uk-checkbox uk-margin-small-right" style="border: 1px solid #FFFFFF" type="checkbox" name="gdpr_agree" required="required" />I agree to my personal data being stored and used according to the <a href="/privacy-policy">privacy policy</a> and <a href="/terms-of-use">terms of use </a> declarations.
            </div>
        </div>
                <button type="submit" class="uk-button uk-button-primary btn btn-primary btn-lg pull-right uk-float-right uk-margin">Submit</button>
    </div>

</form>      </div>
    </div>
  </div>
    </div>
    </div>
</section>


<div class="uk-section uk-section-muted uk-padding-remove-vertical  1 " >
    <div class="uk-container">
    <div class="footer">
    <ul class="uk-subnav uk-subnav-line uk-icon-small tm-line-zero uk-float-left">
        <li><a target="_blank"title="Facebook" href="https://www.facebook.com/border.kei.chamber.el/" class="uk-icon uk-margin-medium-right" uk-icon="icon: facebook; ratio: 2"></a></li>
        <li><a target="_blank" href="https://twitter.com/bkcob" title="Twitter" class="uk-icon uk-margin-medium-right" uk-icon="icon: twitter; ratio: 2"></a></li>
        <li><a target="_blank" href="https://www.linkedin.com/in/bkcob/" title="LinkedIn" class="uk-icon uk-margin-medium-right" uk-icon="icon: linkedin; ratio: 2"></a></li>
        <li><a target="_blank" href="https://www.instagram.com/bkcob/" title="Instagram" class="uk-icon uk-margin-medium-right" uk-icon="icon: instagram; ratio: 2"></a></li>
    </ul>
    </div>
    </div>
</div>


<div class="uk-section uk-section-default uk-section-xsmall" style="display: none">

    <div class="uk-container">

        <div class="uk-child-width-1-2@m" uk-grid>

                      <div class="uk-text-left@m uk-text-center">
					  <span class="uk-text-small">BKCOB</span>
              <!-- <span class="uk-text-small">UI3Kitify Theme Created by <a href="https://www.suchan.me" target="_blank">Sven Suchan</a> for <a href="https://www.pagekit.com" target="_blank">Pagekit</a></span> -->
            </div>


        </div>

    </div>

</div>


@endsection
