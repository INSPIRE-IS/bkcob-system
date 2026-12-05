@extends('layouts.backend')

@section('content')
<div class="uk-width-auto">
    <h2>Members</h2>
    <a href="javascript:void(0)" onclick="addMember()"  id="add" class="uk-button uk-button-primary uk-icon uk-align-right">
        <span uk-icon="icon: plus; "></span> Add Member
    </a>
</div>

<table id="products-table" class="uk-table uk-table-striped display" style="width:100%">
    <thead width="100%">
        <th width="25%">Business</th>
        <th width="10%">Name</th>
        <th width="10%">Surname</th>
        <th width="25%">Email</th>
        <th width="10%">Active</th>
        <th width="20%">Actions</th>
    </thead>
    <tbody>

    </tbody>
</table>
<div id="module-modal" class="uk-modal-full uk-modal" uk-modal>
    <div class="uk-modal-dialog">
        <button class="uk-modal-close-full uk-close-large" type="button" uk-close></button>
        <div class="uk-modal-header">
            <h2 class="uk-modal-title">Member <small>ID <i id="m_id"></i> &apos; has firetoken <i id="fireToken"></i></small></h2>
        </div>
        <form class="uk-form-stacked" method="POST" action="{{route('author.member.store')}}" enctype="multipart/form-data">

            <div class="uk-modal-body" uk-overflow-auto>
            <span id="messageError" style="display=none" class="alert-message"></span>

            @csrf
            <input type="hidden" name="part" value="{{encrypt('member')}}">

            <input type="hidden" name="mem_id" id="mem_id">

            <div class="uk-child-width-expand@s uk-margin-medium-top" uk-grid>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="bid">Business</label>
                        <div class="uk-form-controls">
                            <select id="bid" name="bid" class="uk-select">
                                <option value="" disabled selected>Select</option>
                                @foreach($businesses as $business)
                                    <option value="{{$business->bid}}">{{$business->company_name}}</option>
                                @endforeach
                            </select>
                            <span id="module_idError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="mem_code">Membership Code</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="mem_code" name="mem_code" value="" type="text" placeholder="The page title header">
                            <span id="mem_codeError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
                <div class="uk-margins">
                    <label class="uk-form-label" for="role_id">Role (required)</label>
                    <div class="uk-form-controls">
                        <select id="role_id" name="role_id" required class="uk-select">
                            <option value="" disabled selected>Select</option>
                            @foreach($contactRoles as $role)
                                <option value="{{$role->cr_id}}">{{$role->name}}</option>
                            @endforeach
                        </select>
                        <span id="module_idError" class="alert-message"></span>
                    </div>
                </div>
            </div>
            <div class="uk-child-width-expand@s uk-margin-medium-top" uk-grid>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="title">Title</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="title" name="title" value="" type="text" placeholder="title">
                            <span id="titleError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="initial_name">Initial Name (required)</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="initial_name" required name="initial_name" value="" type="text" placeholder="First name or Initials">
                            <span id="initial_nameError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="surname">Surname (required)</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="surname" required name="surname" value="" type="text" placeholder="surname">
                            <span id="surnameError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="uk-child-width-expand@s uk-margin-medium-top" uk-grid>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="position">Position</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="position" name="position" value="" type="text" placeholder="Company title">
                            <span id="positionError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="email">Email</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="email" name="email" value="" type="email" placeholder="email address">
                            <span id="emailError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="email">Telephone</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="telephone" name="telephone" value="" type="tel" placeholder="Landline">
                            <span id="telephoneError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="uk-child-width-expand@s uk-margin-medium-top" uk-grid>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="cell">Mobile Number</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="cell" name="cell" value="" type="tel" placeholder="Mobile">
                            <span id="cellError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
                <div class="uk-margins">
                    <label class="uk-form-label" for="g_id">Notification Group (required)</label>
                    <div class="uk-form-controls">
                        <select id="g_id" name="g_id" required class="uk-select">
                            <option value="" disabled selected>Select</option>
                            @foreach($fcm_groups as $fcm_group)
                                <option value="{{$fcm_group->g_id}}">{{$fcm_group->name}}</option>
                            @endforeach
                        </select>
                        <span id="module_idError" class="alert-message"></span>
                    </div>
                </div>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="active">Active</label>
                        <div class="uk-form-controls">
                            <select id="active" name="active" class="uk-select">
                                <option value="" disabled selected>Select</option>
                                @foreach($actives as $active)
                                    <option value="{{$active->id}}">{{$active->name}}</option>
                                @endforeach
                            </select>
                            <span id="module_idError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="uk-child-width-expand@s uk-margin-medium-top" uk-grid>

            </div>
            <div class="uk-child-width-expand@s uk-margin-medium-top" uk-grid>

            </div>
            <div class="uk-child-width-expand@s uk-margin-medium-top" uk-grid>

            </div>
        </div>
        <div class="uk-modal-footer uk-text-right">

            <button class="uk-button uk-button-default uk-modal-close" type="button">Cancel</button>
			<button class="uk-button uk-button-warning" type="reset">Reset</button>
            <button type="submit" id="data-btn" class="uk-button uk-button-default uk-icon uk-align-right uk-margin-remove-bottom uk-width-1-4"><span uk-icon="icon: file-edit; "></span> Save</button>
        </div>
        </form>
    </div>
</div>
<script>
$(document).ready(function() {

    let _url = 'membersData';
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

    /*    var n = document.createElement('script');
    n.setAttribute('language', 'JavaScript');
    n.setAttribute('src', 'https://debug.datatables.net/debug.js');
    document.body.appendChild(n);*/
});
function clearForm(){
    $("#m_id").html('');
    $("#mem_id").val('');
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
    $("#g_id").val('');
    $("#fireToken").html('');
    $("#active").val('');
}
function addMember() {
            //clearForm();
			UIkit.modal($('#module-modal'), {'bg-close':false});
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
                $("#m_id").html(res.mem_id);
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
                $("#g_id").val(res.group_member.g_id);
                let fire = 'No';
                if(res.fireToken != ''){
                    fire = 'Yes';
                }
                $("#fireToken").html(fire);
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
