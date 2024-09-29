<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login with Tailwind</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet" />

    <!-- Tailwind CSS -->
    <link href="https://unpkg.com/tailwindcss@^2/dist/tailwind.min.css" rel="stylesheet" />

    <!-- Custom Styles -->
    <style>
      * {
        font-family: 'Poppins', sans-serif;
      }
      body {
        background-image: linear-gradient(to bottom left, #87CEFA 0%, #D3D3D3 50%, #b2ff66 100%);
}
    </style>
  </head>

  <body>
    <main class="min-h-screen flex flex-col items-center justify-center py-12 px-4 sm:px-6 lg:px-8 space-y-10">

      <!-- Login Container with Gradient -->
      <div class="max-w-md w-full bg-gradient-to-b from-gray-200 to-blue-200 shadow-lg rounded-lg p-7 space-y-6">
        <!-- Branding Container -->
        <div class="flex items-center space-x-3 justify-center my-0">
          <!-- Logo Image -->
          <img src="{{ asset('images/logo-sky.png') }}" alt="Logo" class="h-16 w-auto" />
          <!-- Branding Text -->
          <img src="{{ asset('images/text-sky.png') }}" alt="Text Logo" class="h-8 w-auto" />
        </div>

        <!-- Sign In Title -->
        
         <h1 class="text-center text-2xl font-sans font-bold text-gray-700 ">Sign In</h1>
         
      
        <!-- Sign In Form -->
        <form class="space-y-4">
          <!-- Email Field -->
          <div class="flex flex-col">
            <label for="email" class="text-sm font-bold text-gray-600 mb-1">Username</label>
            <input
              type="text"
              name="email"
              id="email"
              placeholder="Enter your Username"
              class="border border-gray-300 rounded-md bg-white px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-indigo-500"
            />
          </div>

          <!-- Password Field -->
          <div class="flex flex-col">
            <label for="password" class="text-sm font-bold text-gray-600 mb-1">Password</label>
            <input
              type="password"
              name="password"
              id="password"
              placeholder="Enter your Password"
              class="border border-gray-300 rounded-md bg-white px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-indigo-500"
            />
          </div>

          <!-- Remember Me Checkbox -->
          <div class="flex justify-between text-sm">
            <div class="flex items-center space-x-2">
              <input
                type="checkbox"
                name="remember"
                id="remember"
                class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
              />
              <label for="remember" class="text-gray-600">Remember me</label>
            </div>
          </div>

          <!-- Sign In Button -->
          <div>
    <button type="submit" class="w-full bg-blue-600 text-white rounded-md py-2 hover:bg-blue-700 transition duration-150 ease-in-out">
      Sign in
    </button>
    <div class="mt-5">
        <h1 class="text-center text-xs font-inter text-gray-500">created by HSSE & General Affair</h1>
    </div>
</div>

          </div>
        </form>
      </div>
    </main>
  </body>
</html>
