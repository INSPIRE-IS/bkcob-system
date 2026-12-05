@extends('layouts.backend')

@section('content')
<a href=" {{URL::previous()}}" class="uk-button uk-button-link uk-icon tm-back"><span uk-icon="icon: chevron-left; "></span>Back</a>
<div class="uk-child-width-expand@s uk-margin-small-top uk-flex-top" uk-grid>
    <div>

        <div class="uk-flex uk-flex-wrap ">
            <div class="uk-width-1-1">
                <h2 class="uk-h3">Module Page</h2>
            </div>
            <div class="uk-width-1-1">
                <ul class="uk-breadcrumb">
                <li><a href="">Pages</a></li>
                    <li class="uk-disabled">Module Page</li>
                </ul>
            </div>
        </div>
    </div>
    <br />
    <br />
    <div class="uk-width-auto">
    <!--    <a href="#" class="uk-button uk-button-primary uk-icon uk-align-right"><span uk-icon="icon: plus; "></span> Preview Page</a> -->
    </div>
</div>

@if($bussinesses == '') <!-- $data != '' count($data) == 0-->
<h1>no data</h1>
<!--/.form-->
@else
<div class="uk-card uk-card-default uk-width-1-1@m">
    <div class="uk-card-header">
        <div class="uk-grid-small uk-flex-middle uk-grid" uk-grid="">
         <!--   <div class="uk-width-auto uk-first-column">
                <img class="uk-border-circle" width="40" height="40" src="http://i.expresspixel.com/unsplash.it/40/40?image=1074">
            </div> -->
            <div class="uk-width-expand">
                <div class="card-header font-weight-bold">Configure Module page
              <!--  <h3 class="uk-card-title uk-margin-remove-bottom">Title</h3>
                <p class="uk-text-meta uk-margin-remove-top"><time datetime="2016-04-01T19:00">April 01, 2016</time></p> -->
            </div>
        </div>
    </div>
    <div class="uk-card-body">
        <!-- start-portfolio href="#module-modal" uk-toggle=""-->
        <div class="uk-width-auto">
            <h2>Module</h2>
            <a href="javascript:void(0)" onclick="addPage()"  id="add" class="uk-button uk-button-primary uk-icon uk-align-right">
                <span uk-icon="icon: plus; "></span> New Module
            </a>
        </div>
        <div class="uk-table-responsive">
            <table id="laravel_crud" class="uk-table uk-table-striped">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Body</th>
                    <th>contact_numb</th>
                    <th>main_email_Contact</th>
                    <th>business_directory</th>
                    <th>Status</th>
                    <th>Options</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bussinesses as $key => $value)
                <tr id="row_{{$value->buss_id}}">
                    <td>{!!Str::limit($value->company_name, 15)!!}</td>
                    <td>{!!Str::limit($value->description, 20)!!}</td>
                    <td>{{$value->contact_numb}}</td>
                    <td>{{$value->main_email_Contact}}</td>
                    <td>{{$value->business_directory}}</td>
                    <td>{{ $value->active }}</td>
                    <td>
                        <ul class="uk-iconnav">
                            <li><a href="javascript:void(0)" id="edit-btn" data-id="{{ $value->id }}" onclick="editPage('module', {{ $key }})" uk-icon="icon: file-edit">Edit</a></li>
                            <li><a href="javascript:void(0)" id="del-btn" data-id="{{ $value->id }}" onclick="deletePage(event.target)" uk-icon="icon: trash">Delete</a></li>
                        </ul>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{-- Pagination --}}
        <div class="paginate">
            {!! $bussinesses->links() !!}
        </div>
        <div id="module-modal" uk-modal>
            <div class="uk-modal-dialog">
                <button class="uk-modal-close-default" type="button" uk-close></button>
                <div class="uk-modal-header">
                    <h2 class="uk-modal-title">Module</h2>
                </div>
                <form class="uk-form-stacked" method="POST" action="{{route('author.businesses.store')}}" enctype="multipart/form-data">

                    <div class="uk-modal-body">
                    <span id="messageError" style="display=none" class="alert-message"></span>

                    @csrf
                    <input type="hidden" name="part" value="{{encrypt('business')}}">

                    <input type="hidden" name="id" id="module_id">
                    <input type="hidden" id="module_old_image" name="module_old_image">
                    <div class="uk-child-width-expand@s uk-margin-medium-top" uk-grid>
                        <div>
                            <div class="uk-margins">
                                <label class="uk-form-label" for="module_theme">theme</label>
                                <div class="uk-form-controls">
                                    <input class="uk-form-label"value="" disabled>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="uk-margins">
                                <label class="uk-form-label" for="industry">industry</label>
                                <div class="uk-form-controls">
                                    <select id="industry" name="industry_id" class="uk-select">
                                        <option value="" disabled selected>Select</option>
                                        @foreach($industries as $industry)
                                            <option value="{{$industry->id}}">{{$industry->name}}</option>
                                        @endforeach
                                    </select>
                                    <span id="module_idError" class="alert-message"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="uk-child-width-expand@s uk-margin-medium-top" uk-grid>
                        <div>
                            <div class="uk-margins">
                                <label class="uk-form-label" for="module_title">Title</label>
                                <div class="uk-form-controls">
                                    <input class="uk-input" id="module_title" name="title" value="" type="text" placeholder="The page title header">
                                    <span id="module_titleError" class="alert-message"></span>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="uk-margins">
                                <!-- Logo -->
                                <label class="uk-form-label" for="module_image"style="cursor: pointer;">Module Image</label>
                                <div class="uk-form-controls">
                                    <input type="file"  accept="image/*" name="image" id="module_image"  onchange="loadFile('module',event)" style="display: none;">
                                    <img id="module_image_output" width="120" src="" />
                                    <span id="module_bodyError" class="alert-message"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="uk-child-width-expand@s uk-margin-medium-top" uk-grid>
                        <div>
                            <div class="uk-margins">
                                <label class="uk-form-label" for="module_price">price</label>
                                <div class="uk-form-controls">
                                    <input class="uk-input" id="module_price" name="price" value="" type="text" placeholder="The Module price">
                                    <span id="module_priceError" class="alert-message"></span>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="uk-margins">
                                <label class="uk-form-label" for="module_status">Status</label>
                                <div class="uk-form-controls">
                                    <select id="module_status" name="status_id" class="uk-select">
                                        <option value="" disabled selected>Select</option>

                                    </select>
                                    <span id="module_idError" class="alert-message"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="uk-margin">
                            <label class="uk-form-label" for="module_body">Body</label>
                            <div class="uk-form-controls">
                                <textarea class="uk-textarea" rows="5" id="module_body" name="body" placeholder="Meta tags are snippets of text that describe a page's content; the meta tags don't appear on the page itself, but only in the page's source code. Meta tags are essentially little content descriptors that help tell search engines what a web page is about."></textarea>
                                <span id="module_bodyError" class="alert-message"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="uk-modal-footer uk-text-right">

                    <button class="uk-button uk-button-default uk-modal-close" type="button">Cancel</button>
                    <button type="submit" id="data-btn" class="uk-button uk-button-default uk-icon uk-align-right uk-margin-remove-bottom uk-width-1-4"><span uk-icon="icon: file-edit; "></span> Save</button>
                </div>
                </form>
            </div>
        </div>
        <!-- end-portfolio -->
    </div>
    <div class="uk-card-footer">
      <!--  <a href="#" class="uk-button uk-button-text">Read more</a> -->
    </div>
    <div class="uk-margin-large-bottom"><br /></div>
    <div class="footer-buttons">
        <div class="footer-padding">
        </div>
    </div>

</div>

@endif
    <script>
        //$('#laravel_crud').DataTable();
        const businessArr  = {!! json_encode($bussinesses) !!};

        var loadFile = function(part, event) {
            if(part === 'module'){
                var image = document.getElementById('module_image_output');
            }
            image.src = URL.createObjectURL(event.target.files[0]);
        };

    function clearForm(){
        $("#theme_id").val('');
        $("#module_id").val('');
        $("#module_title").val('');
        // $("#module_body").val(moduleArr[id].body);

        $("#module_price").val('');
        $("#module_old_image").val('');
        let img = '';
        $("#module_image_output").attr("src",img);
        $("#module_theme").val('');
        $("#module_status").val('');
        $("#module_category").val('');
    }
    function addPage() {
        clearForm();
        $("#theme_id").val({!! request()->segment(3) !!});
        UIkit.modal($('#module-modal')).show();
    }
    function editPage(elem, id) {

        clearForm();
        if(elem == 'module'){
            //$("#module_id").val(response.page.module_id);
            //$("#page_id").val(response.page.id);
            $("#module_id").val(moduleArr[id].id);
            $("#module_title").val(moduleArr[id].title);
            $("#module_body").val(moduleArr[id].body);
            $("#module_price").val(moduleArr[id].price);
            $("#module_old_image").val(moduleArr[id].image);
            $("#module_theme").val(moduleArr[id].theme["name"]);
            $("#module_status").val(moduleArr[id].status_id);
            $("#module_category").val(moduleArr[id].status_id);
            UIkit.modal($('#module-modal')).show();
        }
    }

</script>
    <style>
        .alert-message {color: red;}
        table {border-collapse:collapse; table-layout:fixed; width:310px;}
        table td {border:solid 1px #fab; width:100px; word-wrap:break-word;}

        .paginate ul li {
            font-size: 24px;
            display: inline-block;

        }
    </style>
@endsection
