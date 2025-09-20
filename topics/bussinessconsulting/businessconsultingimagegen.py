import requests
import random
import os
# Replace with your Unsplash access key
ACCESS_KEY = "UaxJ3GORw0mhMmGCFErxN_3rJMnPWTUok1qLgGfdB5g"

# Define how many images to download
num_images = 5

# Define desired image size (optional)
size = "1080x720"

# List of business-related search terms
search_terms = ["office", "meeting", "Business",  "brainstorm"]

# Define the path to store the images
custom_path = r"C:\Users\juliu\OneDrive\Documents\Companies\WriteNow Agency\WritenowAgencyNEWWEBSITE\megakit-bootstrap-main\theme\topics\businessconsulting"

# Create the directory if it doesn't exist
os.makedirs(custom_path, exist_ok=True)

# Create a list to store image URLs
image_urls = []

for _ in range(num_images):
    # Choose a random search term
    search_term = random.choice(search_terms)

    # Build the API request URL
    url = f"https://api.unsplash.com/photos/random?query={search_term}&client_id={ACCESS_KEY}"

    # Add size parameter if desired
    if size:
        url += f"&w={size}&h={size}"

    # Send the request and handle response
    response = requests.get(url)
    response.raise_for_status()  # Raise an error for non-2xx status codes

    # Extract image URL from response
    image_data = response.json()
    image_url = image_data["urls"]["regular"]

    # Add image URL to the list
    image_urls.append(image_url)

# Download and save the images
for i, url in enumerate(image_urls):
    filename = os.path.join(custom_path, f"business_image_{i+1}.jpg")
    response = requests.get(url, stream=True)
    response.raise_for_status()

    with open(filename, "wb") as f:
        for chunk in response.iter_content(1024):
            f.write(chunk)

    print(f"Image {i+1} downloaded: {filename}")

print("All images downloaded successfully!")
