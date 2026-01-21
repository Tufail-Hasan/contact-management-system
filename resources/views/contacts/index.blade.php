<!DOCTYPE html>
<html>
<head>
    <title>Contact List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
        }
        .container {
            width: 80%;
            margin: 40px auto;
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            margin-bottom: 15px;
        }
        a.add-btn {
            display: inline-block;
            margin-bottom: 15px;
            padding: 8px 12px;
            background: #28a745;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table th {
            background: #007bff;
            color: #fff;
            padding: 10px;
        }
        table td {
            padding: 8px;
            border: 1px solid #ddd;
            text-align: center;
        }
        .success {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
        }
        .edit-btn {
            background: #ffc107;
            padding: 5px 8px;
            color: #000;
            text-decoration: none;
            border-radius: 4px;
        }
        .delete-btn {
            background: #dc3545;
            color: #fff;
            border: none;
            padding: 5px 8px;
            border-radius: 4px;
            cursor: pointer;
        }
        form {
            display: inline;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>📋 Contact List</h2>

    <a href="{{ route('contacts.create') }}" class="add-btn">➕ Add Contact</a>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Action</th>
        </tr>

        @foreach($contacts as $contact)
        <tr>
            <td>{{ $contact->name }}</td>
            <td>{{ $contact->email }}</td>
            <td>{{ $contact->phone }}</td>
            <td>
                <a href="{{ route('contacts.edit',$contact->id) }}" class="edit-btn">Edit</a>

                <form action="{{ route('contacts.destroy',$contact->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="delete-btn" type="submit">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>

</body>
</html>
