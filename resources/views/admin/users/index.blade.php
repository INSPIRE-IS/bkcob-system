@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Users</div>

                <div class="card-body">

                        <table class="table">
                            <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Name</th>
                                <th scope="col">email</th>
                                <th scope="col">Role</th>
                                <th scope="col">Actions</th>
                            </tr>
                            </thead>
                     @foreach($users as $user)
                            <tbody>
                            <tr>
                            <th scope="row">{{$user->id}}</th>
                                <td>{{$user->name}}</td>
                                <td>{{$user->email}}</td>
                                <td>{{implode(', ',$user->roles()->get()->pluck('name')->toArray())}}</td>
                                <td>
                                @can('edit-users')
                                <a href="{{route('admin.users.edit',$user->id)}}" type="button" class="btn btn-sm btn-primary float-left">Edit</a>
                                @endcan
                                @can('delete-users')
                                <form action="{{route('admin.users.destroy',$user)}}" method="POST" class=" float-left">
                                    @csrf
                                    {{method_field('DELETE')}}
                                    <button type="submit"  type="button" class="btn btn-sm btn-warning ">Remove</button>
                                </form>
                                @endcan
                                </td>
                            </tr>
                            </tbody>
                    @endforeach
                        </table>


                </div>
            </div>
        </div>
    </div>
</div>
@endsection
