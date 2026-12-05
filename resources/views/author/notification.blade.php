@extends('layouts.backend')

@section('content')
<div class="uk-width-auto">
    <h2>Notifications</h2>
    <a href="javascript:void(0)" onclick="addNotification()"  id="add" class="uk-button uk-button-primary uk-icon uk-align-right">
        <span uk-icon="icon: plus; "></span> Add Notification
    </a>
</div>
<table id="products-table" class="uk-table uk-table-striped display" style="height:100%, width:100%">
    <thead width="100%">
        <th width="25%">Category</th>
        <th width="10%">Title</th>
        <th width="10%">Date</th>
        <th width="10%">Group</th>
        <th width="20%">Actions</th>
    </thead>
    <tbody>

    </tbody>
</table>
<div id="module-modal" class="uk-modal-full uk-modal" uk-modal >
    <div class="uk-modal-dialog">
        <button class="uk-modal-close-full uk-close-large" type="button" uk-close></button>
        <div class="uk-modal-header">
            <h2 class="uk-modal-title">Notification</h2>
        </div>
        <div class="uk-child-width-1-2@s uk-grid" uk-grid="">
            <div class="uk-width-1-2@s">
                <form class="uk-form-stacked" method="POST" enctype="multipart/form-data">
                <div class="uk-modal-body">
                    <span id="messageError" style="display=none" class="alert-message"></span>

                    @csrf
                    <input type="hidden" name="part" id="part" value="{{encrypt('notification')}}">
                    <input type="hidden" name="old_image" id="old_image">
                    <input type="hidden" name="note_id" id="note_id">

                    <div class="uk-child-width-expand@s uk-margin-medium-top" uk-grid>
                        <div>
                            <div class="uk-margins">
                                <label class="uk-form-label" for="title">Category</label>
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
                                <label class="uk-form-label" for="sub_title">Title</label>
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
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="uk-margins">
                                <label class="uk-form-label" for="n_time">Time</label>
                                <div class="uk-form-controls">
                                    <input class="uk-input" id="n_time" name="n_time" onblur="updateCtrl('html','n_time')" type="time" placeholder="hrs:mins" pattern="^([0-1]?[0-9]|2[0-4]):([0-5][0-9])(:[0-5][0-9])?$">
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="uk-form-label"><input class="uk-checkbox" type="checkbox" id="send_rsvp" name="send_rsvp" onchange="updateCtrl('btn','send_rsvp')"> Send RSVP</label>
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
                                <label class="uk-form-label" for="image"style="cursor: pointer;">Image</label>
                                <div class="uk-form-controls">
                                    <input type="file"  accept="image/*" name="image" id="image"  onchange="loadFile('module',event)" onblur="fileSelect()" style="display: none;">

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
                                    <input class="uk-input" id="url_link" name="url_link" onblur="updateCtrl('btn','url_link')" type="text" placeholder="link to a resource">
                                    <span id="url_linkError" class="alert-message"></span>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="uk-margins">
                                <label class="uk-form-label" for="g_id">Send to Group (required)</label>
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

                    <button type="button" class="uk-button uk-button-danger uk-modal-close uk-width-1-4">Cancel</button>
                    <input type="reset" class="uk-button uk-button-secondary uk-width-1-4" />
                    <button type="button" onclick="createData()" id="data-btn" class="uk-button uk-button-primary uk-width-1-4">Save/Send</button>
                </div>
                </form>
            </div>

            <div class="uk-width-1-4@s">
                <div class="uk-card uk-card-default uk-card-small">
                    <div class="uk-card-media-top">
						<img  id="module_image_output" src="{{asset('public/img/placeholder_600x400.svg')}}" alt="no image selected">
                    </div>
                    <div class="uk-card-body">
                        <h2 class="uk-card-title" id="m-title">Select Title required</h2>
                        <h4><span id="m-n_date">Select Date required</span>
                        <span id="m-n_time">Select time</span></h4>
                        <h3 id="m-sub_title">Add sub title required</h3>
                        <p id="m-message">Add a message</p>


                    </div>
                    <div class="uk-card-footer uk-text-right">

                        <input class="uk-button uk-button-default uk-icon uk-align-right uk-margin-remove-bottom uk-width-1-1" type="button" style="display: none" id="m-send_rsvp" value="SEND RSVP" />
                        <input class="uk-button uk-button-default uk-icon uk-align-right uk-margin-remove-bottom uk-width-1-1" type="button" style="display: none" id="m-url_link" value="VIEW LINK" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    <link rel="stylesheet" type="text/css" href="{{asset('public/libs-4/toastr/toastr.min.css')}}"/>
    <script src="{{asset('public/libs-4/toastr/toastr.js')}}"></script>
    <script src="{{asset('public/libs-4/image/compressor.js')}}"></script>
<script>
 //Compressor = null;
$(document).ready(function() {
    var Compressor = window.Compressor;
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

    while(fileArray.length > 0) {
        console.log(fileArray.pop());
    }
    var files =  event.target.files;// FileList object;

    new Compressor(event.target.files[0], imageIcon);
    //self.file_icon(ico);
    new Compressor(event.target.files[0], imageAdd);
    //self.file_add(add);

    // Loop through the FileList and render image files as thumbnails.
    for (var i = 0, f; f = files[i]; i++) {
        // Only process image files.
        if (!f.type.match('image.*')) {
        continue;
        }
        var reader = new FileReader();
        // Closure to capture the file information.
        reader.onload = (function(theFile) {
            return function(e) {
                fileArray.push(new FileModel(escape(theFile.name),e.target.result));
            };
        })(f);
        // Read in the image file as a data URL.
        reader.readAsDataURL(f);
    }
};

var fileArray = new Array();
var file_ico = "" ;
var imageIcon = {
        strict: true,
        checkOrientation: true,
        maxWidth: 30,
        maxHeight: 30,
        minWidth: 0,
        minHeight: 0,
        width: undefined,
        height: undefined,
        quality: 0.3,
        mimeType: 'image/png',
        convertSize: 5000000,
            success: function (result) {
            console.log('Output: ', result);
            //return result;
            file_ico = {'0':result};//URL.createObjectURL();
            fileAdd(file_ico);
            },
            error: function (err) {
            window.alert(err.message);
            return;
            }
};

var file_add = "";
var imageAdd = {
    strict: true,
    checkOrientation: true,
    maxWidth: 300,
    maxHeight: 260,
    minWidth: 0,
    minHeight: 0,
    width: undefined,
    height: undefined,
    quality: 0.3,
    mimeType: 'image/png',
    convertSize: 5000000,
    success: function (result) {
    //console.log('Output: ', result);
    //return result;
    file_add =  {'0':result};//URL.createObjectURL();
    fileAdd(file_add);
    },
    error: function (err) {
        window.alert(err.message);
        return;
    }
};

var fileAdd = function (file) {
    var self = this;
    var files =  file;//event.target.files;// FileList object;

    // Loop through the FileList and render image files as thumbnails.
    for (var i = 0, f; f = files[i]; i++) {

        // Only process image files.
        if (!f.type.match('image.*')) {
        continue;
        }

        var reader = new FileReader();

        // Closure to capture the file information.
        reader.onload = (function(theFile) {
            return function(e) {
                fileArray.push(new FileModel(escape(theFile.name),e.target.result));
            };
        })(f);
        // Read in the image file as a data URL.
        reader.readAsDataURL(f);
    }
};

var FileModel = function (name, src) {
    var self = this;
    this.name = name;
    this.src= src ;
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
// clears modal
function clearForm(){
    $("#note_id").val('');
    $("#old_image").val('');
    $('select[name="title"]').find('option[value=""]').attr("selected",true);
    $("#title").val('');
    $("#sub_title").val('');
    $("#n_date").val('');
    $("#n_time").val('');
    $("#message").val('');
    $("#image").val('');
    $("#url_link").val('');
    $("#send_rsvp").val('');
    $("#m-title").val('');
    $("#m-sub_title").val('');
    $("#m-n_date").val('');
    $("#m-n_time").val('');
    $("#m-message").val('');
    $("#m-image").val('');
    $("#m-url_link").hide();
    $("#m-send_rsvp").hide();
    $("#g_id").val('');
    $('select[name="g_id"]').find('option[value=""]').attr("selected",true);
}
// open modal
function addNotification() {
    clearForm();
    UIkit.modal($('#module-modal'), {'bg-close':false});
    UIkit.modal($('#module-modal')).show();
};
// populate and open modal
function edit(elem, id) {

    clearForm();
    if(elem == 'notification'){

        let _url = `notification/${id}`;
        $.ajax({
            url: _url,
            type: "GET",

        }).then(function (res){
            $("#note_id").val(res.note_id);
            $("#old_image").val(res.addImage);
            let category_id = '';
            if(res.title === null){
                category_id = 0; 
            }else if(res.title == 'News'){
                category_id = 1;
                $("#title").val('News');
                $("#m-title").html('News');
            }else if(res.title == 'Event'){
                category_id = 2;
                $("#title").val('Event');
                $("#m-title").html('Event');
            }else if(res.title == 'Webinar'){
                category_id = 3;
                $("#title").val('Webinar');
                $("#m-title").html('Webinar');
            }
			$('select[name="title"]').find('option[value='+ category_id + ']').attr("selected",true);
            $("#sub_title").val(res.sub_title);
            $("#m-sub_title").html(res.sub_title);
            $("#n_date").val(res.n_date);
            $("#m-n_date").html(res.n_date);
            $("#n_time").val(res.n_time);
            $("#m-n_date").html(res.n_date);
            $("#message").val(res.message);
            $("#m-message").html(res.message);
            $("#image").val("");
            $("#module_image_output").attr('src', res.addImage);
            $("#url_link").val(res.url_link);
            if(res.url_link !== null){
                $('#m-url_link').toggle();
            }
            $("#send_rsvp").val(res.send_rsvp);
            if(res.send_rsvp !== 0){
                $('#m-send_rsvp ').toggle();
            }
            $("#g_id").val(res.g_id);

            UIkit.modal($('#module-modal')).show();
        }).catch(function (err) {
            console.log(JSON.stringify(err));
        });
    }
};
// save notification
function createData() {
        //original image
        //var img_nameO = fileArray.length != 0?fileArray[0].name:'';
        //var img_srcO = fileArray.length != 0?fileArray[0].src:'';
        //icon image
        var icon_name = fileArray.length != 0?fileArray[1].name:'';
        var icon_image = fileArray.length != 0?fileArray[1].src:'';
        //advert image
        var add_name = fileArray.length != 0?fileArray[2].name:'';
        var add_image = fileArray.length != 0?fileArray[2].src:'';
        //var file = fileArray.length != 0?fileArray:'';

    var id = $('#note_id').val();
    let _url     = `notification`;
    var formData = new FormData();
    formData.append('part', $('#part').val());
    formData.append('id', $('#note_id').val());
    formData.append('old_image', $('#old_image').val());
    formData.append('title',$( "#title option:selected" ).text());//$('#title').val());
    formData.append('title_name', $( "#title option:selected" ).text());
    formData.append('sub_title', $('#sub_title').val());
    formData.append('n_date', $('#n_date').val());
    formData.append('n_time', $('#n_time').val());
    formData.append('message', $('#message').val());
    formData.append('iconName', icon_name);
    formData.append('iconImage', icon_image);
    formData.append('addName', add_name);
    formData.append('addImage', add_image);
    //formData.append('image', $('#image')[0].files[0]);
    formData.append('url_link', $('#url_link').val());
    formData.append('send_rsvp', $('input[type=checkbox]:checked').map(function(_, el) {
        return $(el).val();
    }).get());
    formData.append('g_id', $('#g_id').val());
    formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
    $.ajax({
        url: _url,
        type: "POST",
        enctype: 'multipart/form-data', // ADD THIS
        data: formData,
        processData: false,
        contentType: false,
        beforeSend: function(){
            // Handle the beforeSend event
            //$('#data-btn').prop("disabled", true);
            //$('#data-btn').prop("value", 'Sending, please wait...');
        },
        complete: function(){
            // Handle the complete event
            //$('#data-btn').prop("disabled", false);
            //$('#data-btn').prop("value", 'Save');
        },
        success: function(response) {
            if(response.code) {
              Toast('success', 'toast-top-full-width', response.message,2000);

              clearForm();
              UIkit.modal($('#module-modal')).hide();
            }
        },
        error: function(response) {
            //Toast('error', 'toast-bottom-full-width', 'Some error, internet or server!',2000);
           if(response.responseJSON !== null){
                if(typeof(response.responseJSON.errors) !== "undefined"){
                    $('#category_idError').text(response.responseJSON.errors.category_id);
                    $('#meta_titleError').text(response.responseJSON.errors.meta_title);
                    $('#image_linkError').text(response.responseJSON.errors.image_link);
                    $('#meta_descriptionError').text(response.responseJSON.errors.meta_description);
                }
                if(typeof(response.responseJSON.exception) !== "undefined"){
                    $('#messageError').text(response.responseJSON.message);
                    console.log(JSON.stringify(response.responseJSON));
                    $("#messageError").show();
                }
            }else{
                $('#messageError').text('Some Exception!!!');
                console.log(JSON.stringify(response));
                $("#messageError").show();
            }
        }
    });
}
// delete notification
function deleteData(event) {
    var id  = $(event).data("id");
    let _url = `notification/${id}`;
    let _token   = $('meta[name="csrf-token"]').attr('content');

    $.ajax({
        url: _url,
        type: 'DELETE',
        data: {
          _token: _token
        },
        beforeSend: function(){
            // Handle the beforeSend event
            $('#del-btn').prop("disabled", true);
        },
        complete: function(){
            // Handle the complete event
            $('#del-btn').prop("disabled", false);
        },
        success: function(response) {
            Toast('success', 'toast-top-full-width', response.message,2000);
          $("#row_"+id).remove();
        },
        error: function(error) {
            Toast('error', 'toast-bottom-full-width', 'Some error, internet or server!',2000);
          console.log(JSON.stringify(error)); // console.error()
        }
      });
}
// shows toast messages on page
function Toast(_type, _css, _msg, _timeout) {
    toastr.options.extendedTimeOut = _timeout; //1000;
    toastr.options.timeOut = 3000;
    toastr.options.fadeOut = 250;
    toastr.options.fadeIn = 250;
    toastr.options.positionClass = _css;
    toastr[_type](_msg);
}
</script>
<style>
    .alert-message {color: red;}
    table {border-collapse:collapse; table-layout:fixed; width:310px;}
    table td {border:solid 1px #768a8a; width:100px; word-wrap:break-word;}
</style>
@endsection
