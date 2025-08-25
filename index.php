<?php require_once 'includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Virtual Art Exhibition</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="bg-gray-100">
   
    <nav class="bg-white shadow-lg">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex justify-between">
                <div class="flex space-x-7">
                    <a href="index.php" class="flex items-center py-4 px-2">
                        <span class="font-semibold text-gray-500 text-lg">Virtual Exhibition</span>
                    </a>
                </div>
                <div class="hidden md:flex items-center space-x-1">
                    <a href="index.php" class="py-4 px-2 text-gray-500 font-semibold hover:text-blue-500 transition duration-300">Home</a>
                    <a href="gallery.php" class="py-4 px-2 text-gray-500 font-semibold hover:text-blue-500 transition duration-300">Gallery</a>
                    <?php if (isLoggedIn()): ?>
                         <a href="dashboard/<?php echo $_SESSION['role']; ?>.php" class="py-4 px-2 text-gray-500 font-semibold hover:text-blue-500 transition duration-300">Dashboard</a>
                         <a href="contact.php" class="py-4 px-2 text-gray-500 font-semibold hover:text-blue-500 transition duration-300">Contact Us</a>
                        <?php if (isArtist()): ?>
                            <a href="upload.php" class="py-4 px-2 text-gray-500 font-semibold hover:text-blue-500 transition duration-300">Upload Art</a>
                        <?php endif; ?>
                        <a href="logout.php" class="py-4 px-2 text-gray-500 font-semibold hover:text-blue-500 transition duration-300">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="py-4 px-2 text-gray-500 font-semibold hover:text-blue-500 transition duration-300">Login</a>
                        <a href="register.php" class="py-2 px-4 bg-blue-500 text-white font-semibold rounded-lg hover:bg-blue-400 transition duration-300">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    
    <div class="pt-1 relative">
      <video autoplay muted loop class="w-full h-[100vh] object-cover">
      <source src="assets/videos/backgroundvideo.mp4" type="video/mp4">
    </video>
          <div class="absolute inset-0 flex items-center justify-center z-10 bg-black bg-opacity-40">
    <div class="text-center text-white">
      <h1 class="text-4xl md:text-6xl font-bold mb-4">Welcome to the Virtual Exhibition</h1>
      <p class="text-lg md:text-2xl">Experience art like never before</p>
    </div>
  </div>
    </div>

       
    <section class="py-16 bg-gray-50">
      <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-16">How Our Platform Works</h2>

        <!-- Steps Container -->
        <div class="max-w-4xl mx-auto space-y-20">
          <!-- Step 1: Registration -->
          <div class="flex flex-col md:flex-row items-center gap-8">
            <!-- Left side (image/icon) -->
            <div class="md:w-1/2">
              <div class="bg-blue-100 rounded-xl p-8 flex flex-col items-center">
                <div class="bg-blue-500 text-white rounded-full w-16 h-16 flex items-center justify-center text-2xl font-bold mb-4">1</div>
                <h3 class="text-xl font-semibold mb-3 text-center">Create Your Account</h3>
                <img class="h-40 w-auto">
              </div>
            </div>
            <!-- Right side (content) -->
            <div class="md:w-1/2">
              <p class="text-gray-600 mb-4">
                Start by registering as either an <span class="font-medium text-blue-600">Artist</span> or
                <span class="font-medium text-purple-600">Buyer</span>. Provide basic information to create
                your profile.
              </p>
              <ul class="space-y-2 text-gray-600">
                <li class="flex items-start">
                  <svg class="h-5 w-5 text-green-500 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                  </svg>
                  <span>Simple registration process</span>
                </li>
                <li class="flex items-start">
                  <svg class="h-5 w-5 text-green-500 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                  </svg>
                  <span>Choose your role (Artist or Buyer)</span>
                </li>
                <li class="flex items-start">
                  <svg class="h-5 w-5 text-green-500 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                  </svg>
                  <span>Email verification for security</span>
                </li>
              </ul>
            </div>
          </div>

          <!-- Step 2: Login -->
          <div class="flex flex-col md:flex-row items-center gap-8">
            <!-- Right side (content) -->
            <div class="md:w-1/2 md:order-1">
              <p class="text-gray-600 mb-4">
                After registration, log in to access your personalized dashboard. The interface adapts based
                on your account type, showing relevant options and tools.
              </p>
              <ul class="space-y-2 text-gray-600">
                <li class="flex items-start">
                  <svg class="h-5 w-5 text-green-500 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                  </svg>
                  <span>Secure login with email/password</span>
                </li>
                <li class="flex items-start">
                  <svg class="h-5 w-5 text-green-500 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                  </svg>
                  <span>Password recovery options</span>
                </li>
                <li class="flex items-start">
                  <svg class="h-5 w-5 text-green-500 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                  </svg>
                  <span>Role-specific dashboard</span>
                </li>
              </ul>
            </div>
            <!-- Left side (image/icon) -->
            <div class="md:w-1/2 md:order-2">
              <div class="bg-green-100 rounded-xl p-8 flex flex-col items-center">
                <div class="bg-green-500 text-white rounded-full w-16 h-16 flex items-center justify-center text-2xl font-bold mb-4">2</div>
                <h3 class="text-xl font-semibold mb-3 text-center">Login to Your Dashboard</h3>
                <img class="h-40 w-auto">
              </div>
            </div>
          </div>

          <!-- Step 3: Artist Flow -->
          <div class="flex flex-col md:flex-row items-center gap-8">
            <!-- Left side (image/icon) -->
            <div class="md:w-1/2">
              <div class="bg-yellow-100 rounded-xl p-8 flex flex-col items-center">
                <div class="bg-yellow-500 text-white rounded-full w-16 h-16 flex items-center justify-center text-2xl font-bold mb-4">3</div>
                <h3 class="text-xl font-semibold mb-3 text-center">For Artists: Upload Your Artwork</h3>
                <img  class="h-40 w-auto">
              </div>
            </div>
            <!-- Right side (content) -->
            <div class="md:w-1/2">
              <p class="text-gray-600 mb-4">
                As an artist, you can upload high-quality images of your artwork, set prices, add descriptions,
                and categorize your pieces.
              </p>
              <ul class="space-y-2 text-gray-600">
                <li class="flex items-start">
                  <svg class="h-5 w-5 text-green-500 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                  </svg>
                  <span>Upload multiple images per artwork</span>
                </li>
                <li class="flex items-start">
                  <svg class="h-5 w-5 text-green-500 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                  </svg>
                  <span>Set pricing and licensing options</span>
                </li>
                <li class="flex items-start">
                  <svg class="h-5 w-5 text-green-500 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                  </svg>
                  <span>Track views and engagement metrics</span>
                </li>
                <li class="flex items-start">
                  <svg class="h-5 w-5 text-green-500 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                  </svg>
                  <span>Receive purchase notifications</span>
                </li>
              </ul>
            </div>
          </div>
          

          <!-- Step 4: Buyer Flow -->
          <div class="flex flex-col md:flex-row items-center gap-8">
            <!-- Right side (content) -->
            <div class="md:w-1/2 md:order-1">
              <p class="text-gray-600 mb-4">
                Browse curated collections, search by artist or style, and purchase artwork with secure
                payment options.
              </p>
              <ul class="space-y-2 text-gray-600">
                <li class="flex items-start">
                  <svg class="h-5 w-5 text-green-500 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                  </svg>
                  <span>Secure checkout process</span>
                </li>
                <li class="flex items-start">
                  <svg class="h-5 w-5 text-green-500 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                  </svg>
                  <span>Wishlist and collection tracking</span>
                </li>
                <li class="flex items-start">
                  <svg class="h-5 w-5 text-green-500 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                  </svg>
                  <span>Artist following system</span>
                </li>
                <li class="flex items-start">
                  <svg class="h-5 w-5 text-green-500 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                  </svg>
                  <span>Digital receipts and purchase history</span>
                </li>
              </ul>
            </div>
            <!-- Left side (image/icon) -->
            <div class="md:w-1/2 md:order-2">
              <div class="bg-purple-100 rounded-xl p-8 flex flex-col items-center">
                <div class="bg-purple-500 text-white rounded-full w-16 h-16 flex items-center justify-center text-2xl font-bold mb-4">4</div>
                <h3 class="text-xl font-semibold mb-3 text-center">For Buyers: Discover & Purchase Art</h3>
                <img class="h-40 w-auto">
              </div>
            </div>
          </div>
        </div>

        <!-- CTA Button -->
        <div class="text-center mt-16">
          <a href="register.php" class="inline-block bg-gradient-to-r from-blue-500 to-purple-600 text-white font-medium py-3 px-8 rounded-full shadow-lg hover:shadow-xl transition duration-300">
            Get Started Now
          </a>
        </div>
      </div>
    </section>


    <!-- Featured Artworks -->
    <section class="container mx-auto px-6 py-10">
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-8">Featured Artworks</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php
            $artworks = getAllArtworks();
            $featured = array_slice($artworks, 0, 3);
            foreach ($featured as $art): ?>
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <img src="<?php echo $art['image_path']; ?>" alt="<?php echo $art['title']; ?>" class="w-full h-64 object-cover">
                <div class="p-4">
                    <h3 class="font-bold text-xl mb-2"><?php echo $art['title']; ?></h3>
                    <p class="text-gray-700 mb-2">By <?php echo $art['artist_name']; ?></p>
                    <p class="text-gray-700 mb-4">$<?php echo number_format($art['price'], 2); ?></p>
                    <a href="artwork.php?id=<?php echo $art['id']; ?>" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition duration-300">View Details</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <footer style="background-color: #333; color: white; padding: 30px 0; font-family: Arial, sans-serif;">
  <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-wrap: wrap; justify-content: space-between;">

    <!-- Quick Links Section -->
    <div style="width: 200px; margin-bottom: 20px;">
      <h3 style="color: #4CAF50; border-bottom: 2px solid #4CAF50; padding-bottom: 5px;">Quick Links</h3>
      <ul style="list-style: none; padding: 0;">
        <li style="margin-bottom: 8px;"><a href="#" style="color: white; text-decoration: none;">Home</a></li>
        <li style="margin-bottom: 8px;"><a href="#" style="color: white; text-decoration: none;">Dashboard</a></li>
        <li style="margin-bottom: 8px;"><a href="#" style="color: white; text-decoration: none;">Gallery</a></li>
        <li style="margin-bottom: 8px;"><a href="#" style="color: white; text-decoration: none;">Contact Us</a></li>
        <li style="margin-bottom: 8px;"><a href="#" style="color: white; text-decoration: none;">Logout</a></li>
      </ul>
    </div>

    <!-- LinkedIn Link Section -->
    <div style="width: 200px; margin-bottom: 20px; gap: 20px;">
      <h3 style="color: #4CAF50; border-bottom: 2px solid #4CAF50; padding-bottom: 5px;">Connect With Us</h3>
      <a href="https://www.linkedin.com/" target="_blank" style="color: white; text-decoration: none; display: flex; align-items: center;">
        <img src="https://cdn-icons-png.flaticon.com/512/174/174857.png" alt="LinkedIn" style="width: 24px; margin-right: 8px;">
        LinkedIn
      </a>
      <a href="https://www.instagram.com/" target="_blank" style="color: white; text-decoration: none; display: flex; align-items: center;">
        <img src="data:image/jpeg;base64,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" alt="LinkedIn" style="width: 24px; margin-right: 8px;">
        Instagram
      </a>
      <a href="https://www.twitter.com/" target="_blank" style="color: white; text-decoration: none; display: flex; align-items: center;">
        <img src="data:image/png;base64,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" alt="LinkedIn" style="width: 24px; margin-right: 8px;">
        Twitter
      </a>


    </div>

    
    <div style="width: 200px; margin-bottom: 20px;">
      <h3 style="color: #4CAF50; border-bottom: 2px solid #4CAF50; padding-bottom: 5px;">Our Team</h3>
      <ul style="list-style: none; padding: 0;">
       
        <li style="margin-bottom: 8px;">Akanksha Ramdhani Maurya</li>
        
      </ul>
    </div>

    <!-- Contact Us Section -->
    <div style="width: 250px; margin-bottom: 20px;">
      <h3 style="color: #4CAF50; border-bottom: 2px solid #4CAF50; padding-bottom: 5px;">Contact Us</h3>
      <div style="margin-bottom: 10px;">
        <strong>Email:</strong> akanksharamdhanimaurya@gmail.com
      </div>
      <div style="margin-bottom: 10px;">
        <strong>Phone:</strong> +91 9555366641
      </div>
      <div style="margin-bottom: 10px;">
        <strong>Address:</strong> 123 Main Street, City, Country
      </div>
      <div>
        <a href="mailto:alixraven80@example.com" style="color: #4CAF50; text-decoration: none;">Send Email</a> |
        <a href="tel:+91 9555366641" style="color: #4CAF50; text-decoration: none;">Call Us</a>
      </div>
    </div>

    <!-- Copyright Section -->
    <div style="width: 100%; text-align: center; margin-top: 20px; border-top: 1px solid #555; padding-top: 20px;">
      <p> @made by Akankasha.</p>
    </div>
  </div>
</footer>
</body>
</html>