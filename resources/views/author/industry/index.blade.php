@extends('layouts.backend')

@section('content')
<div class="uk-child-width-expand@s uk-margin-small-top uk-flex-top" uk-grid>
    <div>

        <div class="uk-flex uk-flex-wrap ">
            <div class="uk-width-1-1">
                <h2 class="uk-h3">Industry Directory</h2>
            </div>
            <div class="uk-width-1-1">
                <ul class="uk-breadcrumb">
                <li><a href="">Manage</a></li>
                    <li class="uk-disabled">Industry</li>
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
    <h2>Industries</h2>
    <a href="industry/create"  id="add" class="uk-button uk-button-primary uk-icon uk-align-right">
        <span uk-icon="icon: plus; "></span> Add Industry
    </a>
</div>
<div class="uk-table-responsive">
    <table id="products-table" class="uk-table uk-table-striped uk-table-middle">
    <thead >
        <tr width="100%">
            <th width="10%">#</th>
            <th width="60%">Name</th>
            <th width="30%"></th>
        </tr>
    </thead>
    <tbody>
        @if(!empty($industries) && $industries->count())
            @foreach($industries as $industry)
            <tr>
                <td scope="row">{{$industry->ind_id}}</td>
                <td>{{$industry->name}}</td>
                <td>
                    <form action="{{route('author.industry.destroy',$industry)}}" method="POST" class=" float-left">
                        @csrf
                        {{method_field('DELETE')}}
                        <button type="submit" class="uk-button uk-button-danger uk-button-small uk-icon uk-align-right" type="button">Remove <span uk-icon="icon: plus; "></span></button>
                    </form>
                    <a href="{{route('author.industry.edit',$industry->ind_id)}}" class="uk-button uk-button-warning uk-button-small uk-align-right" uk-icon="icon: file-edit">Edit</a>

                </td>
            </tr>
            @endforeach
        @else
            <tr>
                <td colspan="10">There are no data.</td>
            </tr>
        @endif
    </tbody>

</table>
{!! $industries->links() !!}
</div>

    <script>

    </script>
    <style>

article, aside, figcaption, figure, footer, header, hgroup, main, nav, section {
    display: block;
}
.pagination {
    display: flex;
    padding-left: 0;
    list-style: none;
    border-radius: 0.25rem;
}
ol, ul, dl {
    margin-top: 0;
    margin-bottom: 1rem;
}
*, *::before, *::after {
    box-sizing: border-box;
}
ul {
    display: block;
    list-style-type: disc;
    margin-block-start: 1em;
    margin-block-end: 1em;
    margin-inline-start: 0px;
    margin-inline-end: 0px;
    padding-inline-start: 40px;
}
li {
    display: list-item;
    text-align: -webkit-match-parent;
}
.page-item.active .page-link {
    z-index: 3;
    color: #fff;
    background-color: #3490dc;
    border-color: #3490dc;
}
.page-link {
    position: relative;
    display: block;
    padding: 0.5rem 0.75rem;
    margin-left: -1px;
    line-height: 1.25;
    color: #3490dc;
    background-color: #fff;
    border: 1px solid #dee2e6;
}
    </style>
@endsection
