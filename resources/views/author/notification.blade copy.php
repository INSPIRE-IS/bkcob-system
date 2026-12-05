@extends('layouts.backend')

@section('content')
<div class="uk-width-auto">
    <h2>Notifications</h2>
    <a href="javascript:void(0)" onclick="addMember()"  id="add" class="uk-button uk-button-primary uk-icon uk-align-right">
        <span uk-icon="icon: plus; "></span> Add Notification
    </a>
</div>

<table id="products-table" class="uk-table uk-table-striped display" style="width:100%">
    <thead width="100%">
        <th width="25%">Title</th>
        <th width="10%">Sub-Title</th>
        <th width="10%">Date</th>
        <th width="10%">Group Name</th>
        <th width="20%">Actions</th>
    </thead>
    <tbody>

    </tbody>
</table>
<div id="module-modal" class="uk-modal-full uk-modal" uk-modal>
    <div class="uk-modal-dialog">
        <button class="uk-modal-close-default" type="button" uk-close></button>
        <div class="uk-modal-header">
            <h2 class="uk-modal-title">Notification</h2>
        </div>
        <div class="uk-child-width-1-2@s uk-grid" uk-grid="">
            <div >
            <form class="uk-form-stacked" method="POST" action="{{route('author.notification.store')}}" enctype="multipart/form-data">
                <div class="uk-modal-body">
                <span id="messageError" style="display=none" class="alert-message"></span>

                @csrf
                <input type="hidden" name="part" value="{{encrypt('notification')}}">
                <input type="hidden" name="old_image" id="old_image">
                <input type="hidden" name="note_id" id="note_id">

                <div class="uk-child-width-expand@s uk-margin-medium-top" uk-grid>
                    <div>
                        <div class="uk-margins">
                            <label class="uk-form-label" for="title">Title</label>
                            <div class="uk-form-controls">
                                <div class="uk-form-controls">
                                    <select id="title" name="title" class="uk-select" onblur="updateCtrl('sel','title')">
                                        <option value="" disabled selected>Select</option>
                                        @foreach($titles as $title)
                                            <option value="{{$title->id}}">{{$title->name}}</option>
                                        @endforeach
                                    </select>
                                    <span id="titleError" class="alert-message"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="uk-margins">
                            <label class="uk-form-label" for="sub_title">Sub Title</label>
                            <div class="uk-form-controls">
                                <input class="uk-input" id="sub_title" name="sub_title" onblur="updateCtrl('html','sub_title')" type="text" placeholder="The page title header">
                                <span id="sub_titleError" class="alert-message"></span>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="uk-child-width-expand@s uk-margin-medium-top" uk-grid>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="n_date">Date</label>
                        <div class="uk-form-controls">
                            <div class="uk-form-controls">
                                <input class="uk-input" id="n_date" name="n_date" onblur="updateCtrl('html','n_date')" type="date">
                                <span id="n_dateError" class="alert-message"></span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="uk-margins">
                            <label class="uk-form-label" for="n_time">Time</label>
                            <div class="uk-form-controls">
                                <input class="uk-input" id="n_time" name="n_time" onblur="updateCtrl('html','n_time')" type="time" placeholder="hrs:mins" pattern="^([0-1]?[0-9]|2[0-4]):([0-5][0-9])(:[0-5][0-9])?$">
                                <span id="n_timeError" class="alert-message"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="uk-child-width-expand@s uk-margin-medium-top" uk-grid>
                    <div>
                        <div class="uk-margins">
                            <label class="uk-form-label" for="message">Message</label>
                            <div class="uk-form-controls">
                                <textarea class="uk-textarea" rows="5" id="message" name="message" onblur="updateCtrl('html','message')" placeholder="Description of event."></textarea>
                                <span id="messageError" class="alert-message"></span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="uk-margins">
                            <!-- Logo -->
                            <label class="uk-form-label" for="module_image"style="cursor: pointer;">Module Image</label>
                            <div class="uk-form-controls">
                                <input type="file"  accept="image/*" name="image" id="module_image"  onchange="loadFile('module',event)" style="display: none;">

                                <span id="module_bodyError" class="alert-message"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="uk-child-width-expand@s uk-margin-medium-top" uk-grid>
                    <div>
                        <div class="uk-margins">
                            <label class="uk-form-label" for="url_link">URL Link</label>
                            <div class="uk-form-controls">
                                <input class="uk-input" id="url_link" name="url_link" onblur="updateCtrl('btn','url_link')" type="text" placeholder="Company title">
                                <span id="url_linkError" class="alert-message"></span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="uk-margins">
                            <label class="uk-form-label" for="g_id">Group</label>
                            <div class="uk-form-controls">
                                <select id="g_id" name="g_id" class="uk-select" onblur="updateCtrl('g_id')">
                                    <option value="" disabled selected>Select</option>
                                    @foreach($fcmGroups as $fcmGroup)
                                        <option value="{{$fcmGroup->g_id}}">{{$fcmGroup->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="uk-modal-footer uk-text-right">
                        <label><input class="uk-checkbox" type="checkbox" id="send_rsvp" name="send_rsvp" onchange="updateCtrl('btn','send_rsvp')"> Send RSVP</label>
                <button class="uk-button uk-button-default uk-modal-close" type="button">Cancel</button>
                <button type="submit" id="data-btn" class="uk-button uk-button-default uk-icon uk-align-right uk-margin-remove-bottom uk-width-1-4"><span uk-icon="icon: file-edit; "></span> Save</button>
            </div>
            </form>
            </div>
            <div>
                <div class="uk-card uk-card-default uk-card-small">
                    <div class="uk-card-media-top">
                    <img  id="module_image_output" src="{{asset('img/placeholder_600x400.svg')}}" alt="no image selected">
                    </div>
                    <div class="uk-card-body">
                        <h2 class="uk-card-title" id="m-title">Select Title required</h2>
                        <h4><span id="m-n_date">Select Date required</span>
                        <span id="m-n_time">Select time</span></h4>
                        <h3 id="m-sub_title">Add sub title required</h3>
                        <p id="m-message">Add a message</p>
                        <button class="uk-button uk-button-default uk-icon uk-align-right uk-margin-remove-bottom uk-width-1-4" type="button" style="display: none" id="m-send_rsvp">SEND RSVP</button>
                        <button class="uk-button uk-button-default uk-icon uk-align-right uk-margin-remove-bottom uk-width-1-4" type="button" style="display: none" id="m-url_link">VIEW LINK</button>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<script>
$(document).ready(function() {

    let _url = 'notificationData';
    $('#products-table').DataTable({
        "serverSide": true,
        "ajax": {
            url: _url,
            method: "get"
        },
        "columnDefs" : [{
            'targets': [4],
            'orderable': false
        }],
    });

    /*   var n = document.createElement('script');
    n.setAttribute('language', 'JavaScript');
    n.setAttribute('src', 'https://debug.datatables.net/debug.js');
    document.body.appendChild(n); */
});
var loadFile = function(part, event) {
        if(part === 'module'){
            var image = document.getElementById('module_image_output');
        }
        image.src = URL.createObjectURL(event.target.files[0]);
    };
function updateCtrl(typ,elem){
    if(typ === 'sel'){
        let val = $("#"+elem +" option:selected").text();
        $('#m-'+elem).html(val);
    }
    if(typ === 'html'){
        let val = $('#'+elem).val();
        $('#m-'+elem).html(val);
    }
    if(typ === 'btn'){
        $('#m-'+elem).toggle();
    }

}
function clearForm(){
            $("#member_id").val('');
            $("#bid").val('');
            $("#mem_code").val('');
            $("#role_id").val('');
            $("#title").val('');
            $("#initial_name").val('');
            $("#surname").val('');
            $("#position").val('');
            $("#email").val('');
            $("#telephone").val('');
            $("#cell").val('');
            $("#active").val('');
        }
function addMember() {
            clearForm();
            UIkit.modal($('#module-modal')).show();
    };

    function edit(elem, id) {

        clearForm();
        if(elem == 'member'){

            let _url = `member/${id}`;
            $.ajax({
                url: _url,
                type: "GET",

            }).then(function (res){
                $("#mem_id").val(res.mem_id);
                $("#bid").val(res.bid);
                $("#mem_code").val(res.mem_code);
                $("#role_id").val(res.role_id);
                $("#title").val(res.title);
                $("#initial_name").val(res.initial_name);
                $("#surname").val(res.surname);
                $("#position").val(res.position);
                $("#email").val(res.email);
                $("#telephone").val(res.telephone);
                $("#cell").val(res.cell);
                $("#active").val(res.active);
                UIkit.modal($('#module-modal')).show();
            }).catch(function (err) {
                console.log(JSON.stringify(err));
            });

        }
    };
</script>
<style>
    .alert-message {color: red;}
    table {border-collapse:collapse; table-layout:fixed; width:310px;}
    table td {border:solid 1px #768a8a; width:100px; word-wrap:break-word;}
</style>
@endsection
