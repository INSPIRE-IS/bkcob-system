@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">industries</div>

                <div class="card-body">

                        <table class="table">
                            <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Name</th>
                            </tr>
                            </thead>
                            <tbody>
                                @if(!empty($industries) && $industries->count())
                                    @foreach($industries as $industry)
                                    <tr>
                                        <td scope="row">{{$industry->ind_id}}</td>
                                        <td>{{$industry->name}}</td>
                                        <td>
                                            <a href="{{route('author.industry.edit',$industry->ind_id)}}" type="button" class="btn btn-sm btn-primary float-left">Edit</a>
                                            <form action="{{route('author.industry.destroy',$industry)}}" method="POST" class=" float-left">
                                                @csrf
                                                {{method_field('DELETE')}}
                                                <button type="submit"  type="button" class="btn btn-sm btn-warning ">Remove</button>
                                            </form>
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
            </div>
        </div>
    </div>
</div>
@endsection
