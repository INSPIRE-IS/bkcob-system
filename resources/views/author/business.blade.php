@extends('layouts.backend')

@section('content')
<div class="uk-child-width-expand@s uk-margin-small-top uk-flex-top" uk-grid>
    <div>

        <div class="uk-flex uk-flex-wrap ">
            <div class="uk-width-1-1">
                <h2 class="uk-h3">Business Directory</h2>
            </div>
            <div class="uk-width-1-1">
                <ul class="uk-breadcrumb">
                <li><a href="">Manage</a></li>
                    <li class="uk-disabled">Business</li>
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

<div class="uk-width-auto">
    <h2>Businesses</h2>
    <a href="javascript:void(0)" onclick="addBusiness()"  id="add" class="uk-button uk-button-primary uk-icon uk-align-right">
        <span uk-icon="icon: plus; "></span> Add Business
    </a>
</div>
<div class="uk-table-responsive">
    <table id="products-table" class="uk-table uk-table-striped">
    <thead>
        <tr width="100%">
            <th width="15%">Title</th>
            <th width="15%">Description</th>
            <th width="10%">Tel</th>
            <th width="20%">Email</th>
            <th width="12%">In Directory</th>
            <th width="10%">Is Active</th>
            <th width="18%">Actions</th>
        </tr>
    </thead>
    <tbody>

    </tbody>
</table>

<div id="module-modal" class="uk-modal-full uk-modal" uk-modal>
    <div class="uk-modal-dialog">
        <button class="uk-modal-close-full uk-close-large" type="button" uk-close></button>
        <div class="uk-modal-header">
            <h2 class="uk-modal-title">Business</h2>
        </div>
        <form class="uk-form-stacked" method="POST" action="{{route('author.business.store')}}" enctype="multipart/form-data">

            <div class="uk-modal-body" uk-overflow-auto>
            <span id="messageError" style="display=none" class="alert-message"></span>

            @csrf
            <input type="hidden" name="part" value="{{encrypt('business')}}">

            <input type="hidden" name="buss_id" id="buss_id">
            <div class="uk-child-width-expand@s uk-margin-medium-top" uk-grid>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="bid">System id</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="bcid" name="bcid" disabled value="" type="text" placeholder="The page title header">
                            <input class="uk-input" id="bid" name="bid" value="" type="hidden" placeholder="The page title header">
                            <span id="bidError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="mem_code">Pastel #</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="mem_code" name="mem_code" value="" type="text" placeholder="The page title header">
                            <span id="mem_codeError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="cat">Business Category</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="cat" name="cat" value="" type="text" placeholder="The page title header">
                            <span id="catError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="uk-child-width-expand@s uk-margin-medium-top" uk-grid>

                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="company_name">Company Name</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="company_name" name="company_name" value="" type="text" placeholder="The page title header">
                            <span id="company_nameError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="registered_name">Registered Name</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="registered_name" name="registered_name" value="" type="text" placeholder="The page title header">
                            <span id="registered_nameError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="previous_company_name">Previous Company Name</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="previous_company_name" name="previous_company_name" value="" type="text" placeholder="The page title header">
                            <span id="previous_company_nameError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="uk-child-width-expand@s uk-margin-medium-top" uk-grid>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="structure">Structure</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="structure" name="structure" value="" type="text" placeholder="The page title header">
                            <span id="structureError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="old_category">Old Category</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="old_category" name="old_category" value="" type="text" placeholder="The page title header">
                            <span id="old_categoryError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="category">Category</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="category" name="category" value="" type="text" placeholder="The page title header">
                            <span id="categoryError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="uk-child-width-expand@s uk-margin-medium-top" uk-grid>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="company_registration_nr">Company Registration #</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="company_registration_nr" name="company_registration_nr" value="" type="text" placeholder="The page title header">
                            <span id="company_registration_nrError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="vat_registration_nr">Vat Registration #</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="vat_registration_nr" name="vat_registration_nr" value="" type="text" placeholder="The page title header">
                            <span id="vat_registration_nrError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="BEE_Level">BEE Level</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="BEE_Level" name="BEE_Level" value="" type="text" placeholder="The page title header">
                            <span id="BEE_LevelError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="uk-child-width-expand@s uk-margin-medium-top" uk-grid>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="postal_Address1">Postal Address</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="postal_Address1" name="postal_Address1" value="" type="text" placeholder="The page title header">
                            <span id="postal_Address1Error" class="alert-message"></span>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="postal_Address2">Postal Address</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="postal_Address2" name="postal_Address2" value="" type="text" placeholder="The page title header">
                            <span id="postal_Address2Error" class="alert-message"></span>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="city_town">City/Town</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="city_town" name="city_town" value="" type="text" placeholder="The page title header">
                            <span id="city_townError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="uk-child-width-expand@s uk-margin-medium-top" uk-grid>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="postal_code">Postal Code</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="postal_code" name="postal_code" value="" type="text" placeholder="The page title header">
                            <span id="postal_codeError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="physical_Address1">Physical Address</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="physical_Address1" name="physical_Address1" value="" type="text" placeholder="The page title header">
                            <span id="physical_Address1Error" class="alert-message"></span>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="physical_Address2">Physical Address</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="physical_Address2" name="physical_Address2" value="" type="text" placeholder="The page title header">
                            <span id="physical_Address2Error" class="alert-message"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="uk-child-width-expand@s uk-margin-medium-top" uk-grid>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="suburb">Suburb</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="suburb" name="suburb" value="" type="text" placeholder="The page title header">
                            <span id="suburbError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="city">City</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="city" name="city" value="" type="text" placeholder="The page title header">
                            <span id="cityError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="website">Website</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="website" name="website" value="" type="text" placeholder="The page title header">
                            <span id="websiteError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="uk-child-width-expand@s uk-margin-medium-top" uk-grid>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="contact_numb">Contact #</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="contact_numb" name="contact_numb" value="" type="text" placeholder="The page title header">
                            <span id="contact_numbError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="fax_num">Fax #</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="fax_num" name="fax_num" value="" type="text" placeholder="The page title header">
                            <span id="fax_numError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="main_email_Contact">Main Email Contact</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="main_email_Contact" name="main_email_Contact" value="" type="text" placeholder="The page title header">
                            <span id="main_email_ContactError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="uk-child-width-expand@s uk-margin-medium-top" uk-grid>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="other_email1">Other Email</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="other_email1" name="other_email1" value="" type="text" placeholder="The page title header">
                            <span id="other_email1Error" class="alert-message"></span>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="other_email2">Other Email</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="other_email2" name="other_email2" value="" type="text" placeholder="The page title header">
                            <span id="other_email2Error" class="alert-message"></span>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="sector_classification">Sector Classification (required)</label>
                        <div class="uk-form-controls">
                            <select id="sector_classification" name="sector_classification" required class="uk-select">
                                <option value="" disabled selected>Select</option>
                                @foreach($sectors as $sector)
                                    <option value="{{$sector->sec_id}}">{{$sector->name}}</option>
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
                        <label class="uk-form-label" for="industry">Industry (required)</label>
                        <div class="uk-form-controls">
                            <select id="industry" name="industry" required class="uk-select">
                                <option value="" disabled selected>Select</option>
                                @foreach($industries as $industry)
                                    <option value="{{$industry->ind_id}}">{{$industry->name}}</option>
                                @endforeach
                            </select>
                            <span id="module_idError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="type_of_business">Type of Business (required)</label>
                        <div class="uk-form-controls">
                            <select id="type_of_business" name="type_of_business" required class="uk-select">
                                <option value="" disabled selected>Select</option>
                                @foreach($buss_types as $buss_type)
                                    <option value="{{$buss_type->bt_id}}">{{$buss_type->name}}</option>
                                @endforeach
                            </select>
                            <span id="module_idError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="branded_products">Branded Products</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="branded_products" name="branded_products" value="" type="text" placeholder="The page title header">
                            <span id="branded_productsError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div>
                <div class="uk-margin">
                    <label class="uk-form-label" for="description">Description</label>
                    <div class="uk-form-controls">
                        <textarea class="uk-textarea" rows="5" id="description" name="description" placeholder="business description services and other interesting facts."></textarea>
                        <span id="descriptionError" class="alert-message"></span>
                    </div>
                </div>
            </div>
            <div class="uk-child-width-expand@s uk-margin-medium-top" uk-grid>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="business_directory">Include in Business Directory (required)</label>
                        <div class="uk-form-controls">
                            <select id="business_directory" name="business_directory" required class="uk-select">
                                <option value="" disabled selected>Select</option>
                                @foreach($actives as $active)
                                    <option value="{{$active->id}}">{{$active->name}}</option>
                                @endforeach
                            </select>
                            <span id="module_idError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="month_joined">Month Joined</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="month_joined" name="month_joined" value="" type="text" placeholder="The page title header">
                            <span id="month_joinedError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="year_joined">Year Joined</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="year_joined" name="year_joined" value="" type="text" placeholder="The page title header">
                            <span id="year_joinedError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="uk-child-width-expand@s uk-margin-medium-top" uk-grid>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="cert_no">Cert #</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="cert_no" name="cert_no" value="" type="text" placeholder="The page title header">
                            <span id="cert_noError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="year_paid">Year Paid</label>
                        <div class="uk-form-controls">
                            <input class="uk-input" id="year_paid" name="year_paid" value="" type="text" placeholder="The page title header">
                            <span id="year_paidError" class="alert-message"></span>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="active">Active (required)</label>
                        <div class="uk-form-controls">
                            <select id="active" name="active" required class="uk-select">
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
            <div>
                <div class="uk-margin">
                    <label class="uk-form-label" for="comments">Comments</label>
                    <div class="uk-form-controls">
                        <textarea class="uk-textarea" rows="5" id="comments" name="comments" placeholder="Todo's, Requests etc."></textarea>
                        <span id="commentsError" class="alert-message"></span>
                    </div>
                </div>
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
<!-- end-portfolio -->
</div>

    <script>
$(document).ready(function() {
let _url = 'businessData';
$('#products-table').DataTable({
    "serverSide": true,
    "ajax": {
        url: _url,
        method: "get"
    },
    "columnDefs" : [{
        'targets': [6],
        'orderable': false
    }],
});
/*        $.ajax({
            url: _url,
            type: "GET",
        }).then(function (res){
            console.log(JSON.stringify(res));
        }).catch(function (err) {
            console.log(JSON.stringify(err));
        });
    var n = document.createElement('script');
n.setAttribute('language', 'JavaScript');
n.setAttribute('src', 'https://debug.datatables.net/debug.js');
document.body.appendChild(n);*/
});
function clearForm(){
    const items = ["buss_id", "bid", "mem_code", "cat", "company_name", "registered_name",
    "previous_company_name", "structure", "old_category", "category",
    "company_registration_nr", "vat_registration_nr", "BEE_Level", "postal_Address1",
    "postal_Address2", "city_town", "postal_code", "physical_Address1",
    "physical_Address2", "suburb", "city", "website", "contact_numb", "fax_num",
    "main_email_Contact", "other_email1", "other_email2", "sector_classification",
    "industry", "type_of_business", "description", "branded_products",
    "business_directory", "month_joined", "year_joined",
    "cert_no", "year_paid", "comments", "active"];//"last_updated",

    items.forEach(function(item){
        $("#"+item).val('');
    });
}
function addBusiness() {
        //clearForm();
        _url = `business/getBC`;
        $.ajax({
            url: _url,
            type: "GET",
        }).then(function (res){
            console.log(JSON.stringify(res));
            $('#bid').val(res.bid);
            $('#bcid').val(res.bid);
            UIkit.modal($('#module-modal'), {'bg-close':false});
            UIkit.modal($('#module-modal')).show();
        }).catch(function (err) {
            console.log(JSON.stringify(err));
        });
};

function edit(elem, id) {

    clearForm();
    if(elem == 'business'){

        let _url = `business/${id}`;
        $.ajax({
            url: _url,
            type: "GET",

        }).then(function (res){
            if(res !=''){
                Object.keys(res).forEach(function(key) {
                    console.log(key, res[key]);
                    if(key == 'bid'){
                        $('#bcid').val(res[key]);
                    }
                    $("#"+key).val(res[key]);
                });
            }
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
