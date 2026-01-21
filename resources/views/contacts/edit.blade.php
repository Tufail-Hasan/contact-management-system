<!DOCTYPE html>
<html>
<head>
    <title>Edit Contact</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f3f6;
        }
        .box {
            width: 400px;
            margin: 50px auto;
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 12px rgba(0,0,0,0.15);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        input, textarea {
            width: 100%;
            padding: 8px;
            margin-bottom: 12px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
        button {
            width: 100%;
            background: #007bff;
            color: #fff;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        a {
            display: block;
            text-align: center;
            margin-top: 10px;
            text-decoration: none;
            color: #007bff;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>✏️ Edit Contact</h2>

    <form method="POST" action="{{ route('contacts.update',$contact->id) }}">
        @csrf
        @method('PUT')
        <input type="text" name="name" value="{{ $contact->name }}">
        <input type="email" name="email" value="{{ $contact->email }}">
        <input type="text" name="phone" value="{{ $contact->phone }}">
        <textarea name="address">{{ $contact->address }}</textarea>
        <button type="submit">Update Contact</button>
    </form>

    <a href="{{ route('contacts.index') }}">⬅ Back</a>
</div>

</body>
</html>
