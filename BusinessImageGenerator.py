import requests
import random
import os
import shutil

def download_random_business_images(api_key, num_images):
    # Pexels API endpoint for searching business images
    search_url = "https://api.pexels.com/v1/search"
    
    # Set the headers with the API key
    headers = {"Authorization": api_key}
    
    # List to store the downloaded image URLs
    downloaded_urls = []
    
    # Get the directory of the current script
    script_directory = os.path.dirname(os.path.realpath(__file__))
    
    # Ensure the 'images' directory exists in the script directory
    images_directory = os.path.join(script_directory, 'images/ImageGen')
    if not os.path.exists(images_directory):
        os.makedirs(images_directory)
    
    # Fetch random pages until enough unique images are downloaded
    while len(downloaded_urls) < num_images:
        # Randomly choose a page
        page = random.randint(1, 10)  # Assuming there are 10 pages
        
        # Parameters for the API request
        params = {"query": "Software", "per_page": num_images, "page": page}
        
        # Send a GET request to the API endpoint
        response = requests.get(search_url, headers=headers, params=params)
        
        # Check if the request was successful
        if response.status_code == 200:
            # Parse the JSON response
            data = response.json()
            
            # Download the images
            for photo in data["photos"]:
                try:
                    # Get the image URL
                    image_url = photo["src"]["large"]
                    
                    # Check if the URL is already downloaded
                    if image_url not in downloaded_urls:
                        # Download the image
                        response = requests.get(image_url, stream=True)
                        with open(os.path.join(images_directory, f"business_image_{len(downloaded_urls)}.jpg"), "wb") as out_file:
                            shutil.copyfileobj(response.raw, out_file)
                        del response
                        
                        # Add the downloaded URL to the list
                        downloaded_urls.append(image_url)
                        
                        print(f"Downloaded image {len(downloaded_urls)}/{num_images}")
                        
                        # Check if enough images are downloaded
                        if len(downloaded_urls) == num_images:
                            break
                except Exception as e:
                    print(f"Failed to download image: {str(e)}")
        else:
            print(f"Failed to fetch images: {response.status_code} - {response.text}")

# Set the number of images to download
num_images_to_download = 5

# Set your Pexels API key here
pexels_api_key = "uoPRjtDH8IWl8uiK2Bs1SrWPGadoxQY5ueovByo0z3ExmXQ1eKogOrvO"

# Call the function to download random business images
download_random_business_images(pexels_api_key, num_images_to_download)
