<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <body>
    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        <label id="name">name</label>
        <input for='name' type="text" name="name">
        <label for="name">name</label>
        <input id='name' type="text" name="name">
        @error('name')
            {{ $message }}
        @enderror

        <label id="price">price</label>
        <input for='price' type="price" name="price">
        <label for="price">price</label>
        <input id='price' type="price" name="price">
        @error('price')
            {{ $message }}
        @enderror
        <button type = "submit">submit</button>
        <button type= "Create New Product">Create New Product</button>
    </form>
</body>
</html>