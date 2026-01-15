@extends('admin.app')
@section('content')

    <h1>Liste des users</h1>

  





    <div class="container">
    
    
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nom&Prenom</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                     
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        
    






    
    @endsection    
