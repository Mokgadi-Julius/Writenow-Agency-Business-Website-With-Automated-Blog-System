import os
import shutil
import re
import google.generativeai as genai
from dotenv import load_dotenv

# Add your API key here
genai.configure(api_key='AIzaSyAtI70W08RujImKkef9FsXvHUEsUm9EcMA')
model = genai.GenerativeModel('gemini-pro') 

# Function to generate and save content
def generate_and_save_content(counter):
    
    # Generate Free signals post
    print("Generating Free signals post...")
    FreeSignals = model.generate_content("Given the following list topics randomly select one topic'Understanding Forex Basics, Forex vs. Stocks, The Role of Central Banks in Forex Markets, Reading Forex Quotes, How to Choose the Right Forex Broker, Risk Management in Forex, Common Forex Trading Mistakes and How to Avoid Them, Technical Analysis in Forex, Fundamental Analysis Impact on Currency Prices, Introduction to Forex Indicators A Comprehensive Guide, Creating a Solid Forex Trading Plan, The Psychology of Forex Trading Mastering Your Emotions, Scalping vs. Swing Trading Choosing Your Style, Cryptocurrency and Forex A Comparative Analysis, Forex Trading Signals How to Use Them Effectively, The Impact of Economic Indicators on Forex Markets, Diversification in Forex Building a Balanced Portfolio, Automated Trading Pros and Cons, Top 10 Forex Trading Strategies for Success, Forex Trading Journal Importance and Tips for Keeping One, Understanding Leverage in Forex Risks and Rewards, Forex Trading Hours Best Times to Trade, Forex News Trading Navigating Market Volatility, The Role of Interest Rates in Forex, Trading Forex on Mobile Tips for Success, Forex Trading Platforms A Comparative Analysis, The Impact of Political Events on Forex Markets, Analyzing Candlestick Patterns in Forex, Hedging Strategies in Forex Protecting Your Investments, Forex Trading for Passive Income Myth or Reality, The Importance of Patience in Forex Trading, Forex Options Trading A Beginner's Guide, Social Trading Copying Successful Traders, Forex Trading for Millennials Tips and Trends, Mastering Support and Resistance in Forex, The Role of Brokers in Forex Market Integrity, Forex Trading and Tax Implications What You Need to Know, Building a Forex Trading Routine for Success, Understanding Currency Correlations in Forex, Forex Trading for Small Budgets Is It Possible, The Impact of Inflation on Forex Markets, Cryptocurrency Pairs in Forex Exploring Opportunities, Forex Trading and Economic Calendar Events, The Evolution of Forex Past, Present, and Future, Using Fibonacci Retracement in Forex Trading, Forex Trading on a Global Scale Currencies Beyond the Major Pairs, The Art of Scalping Quick Profits in Forex, Forex Trading Myths Debunking Common Misconceptions, Risk-to-Reward Ratio A Crucial Metric in Forex Trading, Forex Trading Terminology A Glossary for Beginners' Please use the following template exactly '<h2>ARTICLE TITLE </h2><p>SUMMARY OF ARTICLE</p>' Change the topic and then create an article with a Creative Title using the template.<h2></h> and one <p></p>.")
    print(FreeSignals.text)

    # Save the response in the article file (GeneratedArticles/article_file_name.txt)
    article_file_name = f"article{counter}.txt"
    generated_articles_directory = "GeneratedArticles"
    if not os.path.exists(generated_articles_directory):
        os.makedirs(generated_articles_directory)

    article_file_path = os.path.join(generated_articles_directory, article_file_name)
    print(f"Saving marketing post to {article_file_path}...")
    with open(article_file_path, 'w', encoding='utf-8') as f:
        f.write(FreeSignals.text)    

            # Save the response in the article file (GeneratedArticles/article_file_name.txt)
    article_file_link = f"article{counter}.html"
    generated_articles_directory = "GeneratedArticles"
    if not os.path.exists(generated_articles_directory):
        os.makedirs(generated_articles_directory)

    # Append Read More link to the article file
    read_more_link = f'<a href="/articlesGen/GeneratedArticles/{article_file_link}">Read More</a>'
    with open(article_file_path, 'a', encoding='utf-8') as f:
        f.write(read_more_link)

    print(f"Saved marketing post with Read More link in {article_file_path}")

    # Generate Complete Article using FreeSignals.text
    print("Generating Complete Article...")
    CompleteArticle = model.generate_content(f"{FreeSignals.text} Given the following information, write a complete detailed article in HTML without changing starting with the Title Provided. Be creative by using modern designs and styles also making sure that the article is long and very detailed. Only provide me with the <!-- Articles section start --><!-- Articles section end --> as I already have the rest of the HTML structure. Use SEO to attract people to my website. Please do not use images.Some important information to take note of [Author Name=Julius Langa] please do not include any dates")

    # Save the second response in the "topics" folder with the same filename as the first response (GeneratedArticles/article_file_name.html)
    topic_directory = "GeneratedArticles"
    if not os.path.exists(topic_directory):
        os.makedirs(topic_directory)

    topic_file_path = os.path.join(topic_directory, article_file_name.replace(".txt", ".html"))
    with open(topic_file_path, 'w', encoding='utf-8') as topic_file:
        topic_file.write(CompleteArticle.text)

    print(f"Saved Complete Article in {topic_file_path}")

    # Copy the template.html file from the specified directory
    template_directory = "C:\\Users\\juliu\\OneDrive\\Documents\\Companies\\Forex Xpert Markets\\Hosting\\public\\articlesGen\\Template"
    template_file_path = os.path.join(template_directory, 'template.html')
    if os.path.exists(template_file_path):
        # Copy the template file to the "topics" directory with the new filename
        shutil.copy(template_file_path, topic_file_path)

        print(f"Copied and renamed template.html to {article_file_name}")

        # Read the content from article.txt
        with open(article_file_path, 'r') as article_file:
            article_content = article_file.read()

        # Read the template.html file
        with open(topic_file_path, 'r') as template_file:
            html_content = template_file.read()

        # Find the positions of the start and end comments
        start_comment_pos = html_content.find('<!-- Articles section start -->')
        end_comment_pos = html_content.find('<!-- Articles section end -->')

        # Check if both start and end comments are found
        if start_comment_pos != -1 and end_comment_pos != -1:
            # Insert the article content between start and end comments
            updated_html_content = (
                html_content[:start_comment_pos + len('<!-- Articles section start -->')] +
                '\n' + CompleteArticle.text + '\n' +
                html_content[end_comment_pos:]
            )

            # Write the updated content back to the article file
            with open(topic_file_path, 'w') as updated_template_file:
                updated_template_file.write(updated_html_content)

            print(f"Content from {article_file_name} appended successfully in {topic_file_path}")
        else:
            print("Start and/or end comments not found in the template.html file.")
    else:
        print(f"Template file not found in {template_directory}")

# Read current article number from the counter file
counter_file_path = "article_counter.txt"
if os.path.exists(counter_file_path):
    with open(counter_file_path, 'r') as counter_file:
        article_number = int(counter_file.read())
else:
    article_number = 9999999  # Replace with your desired starting article number

# Run the code only once
if article_number >= 1:
    # Call the function to generate and save content
    generate_and_save_content(article_number)

    # Update the counter file for the next run
    article_number -= 1
    with open(counter_file_path, 'w') as counter_file:
        counter_file.write(str(article_number))
else:
    print(" Articles Generation Process completed.")


# Update the articles.html file with new articles
txt_files_directory = 'C:\\Users\\juliu\\OneDrive\\Documents\\Companies\\Forex Xpert Markets\\Hosting\\public\\articlesGen\\GeneratedArticles'
html_file_path = 'C:\\Users\\juliu\\OneDrive\\Documents\\Companies\\Forex Xpert Markets\\Hosting\\public\\articles.html'
output_file_path = 'C:\\Users\\juliu\\OneDrive\\Documents\\Companies\\Forex Xpert Markets\\Hosting\\public\\articlesGen\\topics\\allArticles.txt'


# Read content from all .txt files and store it in allArticles.txt
with open(output_file_path, 'w') as output_file:
    for filename in os.listdir(txt_files_directory):
        if filename.endswith('.txt'):
            with open(os.path.join(txt_files_directory, filename), 'r') as txt_file:
                output_file.write(txt_file.read() + '\n\n')

# Read content from allArticles.txt
with open(output_file_path, 'r') as all_articles_file:
    all_articles_content = all_articles_file.read()

# Read content from articles.html
with open(html_file_path, 'r') as html_file:
    html_content = html_file.read()

# Find the position of <!-- Articles content Start --> and <!-- Articles content end -->
start_marker = '<!-- Articles content Start -->'
end_marker = '<!-- Articles content end -->'
start_index = html_content.find(start_marker)
end_index = html_content.find(end_marker) + len(end_marker)

# Replace the content between <!-- Articles content Start --> and <!-- Articles content end -->
new_html_content = html_content[:start_index] + start_marker + '\n' + all_articles_content + '\n' + end_marker + html_content[end_index:]

# Write the updated content back to articles.html
with open(html_file_path, 'w') as html_file:
    html_file.write(new_html_content)

print("Operation completed successfully!")