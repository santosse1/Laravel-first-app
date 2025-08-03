<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://unpkg.com/tailwindcss@^2/dist/tailwind.min.css" rel="stylesheet">
    <title>Document</title>
</head>
<body>
<div class="h-screen md:flex">
	<div
		class="relative overflow-hidden md:flex w-1/2 bg-gradient-to-tr from-blue-800 to-purple-700 i justify-around items-center hidden">
		<div>
			<h1 class="text-white font-bold text-4xl font-sans">GoFinance</h1>
			<p class="text-white mt-1">The most popular peer to peer lending at SEA</p>
			<button type="submit" class="block w-28 bg-white text-indigo-800 mt-4 py-2 rounded-2xl font-bold mb-2">Read More</button>
		</div>
		<div class="absolute -bottom-32 -left-40 w-80 h-80 border-4 rounded-full border-opacity-30 border-t-8"></div>
		<div class="absolute -bottom-40 -left-20 w-80 h-80 border-4 rounded-full border-opacity-30 border-t-8"></div>
		<div class="absolute -top-40 -right-0 w-80 h-80 border-4 rounded-full border-opacity-30 border-t-8"></div>
		<div class="absolute -top-20 -right-20 w-80 h-80 border-4 rounded-full border-opacity-30 border-t-8"></div>
	</div>
	<div class="flex md:w-1/2 justify-center py-10 items-center bg-white">
		<form class="bg-white" method="post" action="/register">
    @csrf
    <h1 class="text-gray-800 font-bold text-2xl mb-1">Register</h1>
    <p class="text-sm font-normal text-gray-600 mb-7">Create your account</p>

    <div class="flex items-center border-2 py-2 px-3 rounded-2xl mb-4">
        <input class="pl-2 outline-none border-none" type="text" name="name" placeholder="Full Name" required />
    </div>

    <div class="flex items-center border-2 py-2 px-3 rounded-2xl mb-4">
        <input class="pl-2 outline-none border-none" type="email" name="email" placeholder="Email Address" required />
    </div>

    <div class="flex items-center border-2 py-2 px-3 rounded-2xl">
        <input class="pl-2 outline-none border-none" type="password" name="password" placeholder="Password" required />
    </div>

    <button type="submit" class="block w-full bg-indigo-600 mt-4 py-2 rounded-2xl text-white font-semibold mb-2">Register</button>
</form>
	</div>
</div>
</body>
</html>