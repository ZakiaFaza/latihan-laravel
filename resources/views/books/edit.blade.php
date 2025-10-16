<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            color: #333;
            margin: 0;
            padding: 2rem;
        }
        .container {
            max-width: 800px;
            margin: auto;
            background: #fff;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        h1 {
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
            margin-bottom: 1.5rem;
        }
        .btn, button, a {
            display: inline-block;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            font-weight: bold;
            transition: background-color 0.3s, transform 0.2s;
            border: none;
            cursor: pointer;
        }
        .btn-update {
            background-color: #27ae60;
        }
        .btn-update:hover {
            background-color: #229954;
            transform: translateY(-2px);
        }
        .btn-back {
            background-color: #95a5a6;
            margin-top: 1rem;
        }
        .btn-back:hover {
            background-color: #7f8c8d;
        }
        form {
            margin-top: 1.5rem;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
        }
        input[type="text"], textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            margin-bottom: 1rem;
        }
        textarea {
            height: 120px;
            resize: vertical;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Edit Book</h1>

    <form action="{{ route('books.update', $book->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div>
            <label for="title">Title:</label>
            <input type="text" id="title" name="title" value="{{ $book->title }}" required>
        </div>
        <div>
            <label for="author">Author:</label>
            <input type="text" id="author" name="author" value="{{ $book->author }}" required>
        </div>
        <div>
            <label for="description">Description:</label>
            <textarea id="description" name="description">{{ $book->description }}</textarea>
        </div>
        
        <button type="submit" class="btn btn-update">Update</button>
    </form>

    <a href="{{ route('books.index') }}" class="btn btn-back">Back to List</a>
</div>

</body>
</html>