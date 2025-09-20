<?php

// Function to check if we should show the popup
function shouldShowPopup() {
    // If form was submitted
    if (isset($_SESSION['promotionSubmitted'])) {
        return false;
    }
    
    // Check last shown time
    if (isset($_SESSION['lastPopupShow'])) {
        $timeout = 10 * 60; // 10 minutes
        if (time() - $_SESSION['lastPopupShow'] < $timeout) {
            return false;
        }
    }
    
    // Update last shown time
    $_SESSION['lastPopupShow'] = time();
    return true;
}

// Add CSS to head section
if (!isset($promotionStylesAdded)):
?>
<!-- Add this at the start of the file -->
<style>
    <?php include 'css/promotion-popup.css'; ?>
</style>
<?php 
$promotionStylesAdded = true;
endif;

// Only output the popup HTML if we should show it
if (shouldShowPopup()):
?>
<!-- Black Friday Popup -->
<div id="blackFridayPopup" class="black-friday-popup">
    <div class="popup-content">
        <span class="close-popup">&times;</span>
        
        <!-- First View - Promotion Advertisement -->
        <div id="promoView" class="popup-view">
            <div class="popup-header">
                <h2>BLACK FRIDAY EXCLUSIVE</h2>
                <h3>Save Up To 50% On All Services!</h3>
            </div>
            
            <div class="offer-details">
                <div class="discount-badge">
                    <span>LIMITED TIME OFFER</span>
                    <div id="countdown" class="countdown"></div>
                </div>
                
                <div class="special-offers">
                    <ul>
                        <li>🚀 30% Off Web Development</li>
                        <li>💼 40% Off Business Solutions</li>
                        <li>🎨 35% Off Creative Services</li>
                        <li>🤖 50% Off AI Implementation</li>
                    </ul>
                </div>
            </div>
            
            <button class="claim-offer-btn" onclick="showLeadForm()">CLAIM YOUR DISCOUNT</button>
            <p class="bonus-text">First 50 customers get an additional 10% off!</p>
        </div>

        <!-- Second View - Lead Form -->
        <div id="leadFormView" class="popup-view" style="display:none;">
            <h3>Complete Your Exclusive Offer</h3>
            <form id="promotionLeadForm" onsubmit="submitLeadForm(event)">
                <div class="form-group">
                    <input type="text" name="fullName" placeholder="Your Name" required>
                </div>
                <div class="form-group">
                    <input type="email" name="email" placeholder="Business Email" required>
                </div>
                <div class="form-group">
                    <input type="tel" name="phone" placeholder="Phone (Optional)">
                </div>
                <div class="form-group">
                    <select name="companySize" required>
                        <option value="">Company Size</option>
                        <option value="1-10">1-10 employees</option>
                        <option value="11-50">11-50 employees</option>
                        <option value="51-200">51-200 employees</option>
                        <option value="201+">201+ employees</option>
                    </select>
                </div>
                <div class="form-group">
                    <select name="serviceInterest" required>
                        <option value="">Primary Interest</option>
                        <option value="web">Web Development</option>
                        <option value="business">Business Solutions</option>
                        <option value="creative">Creative Services</option>
                        <option value="ai">AI Solutions</option>
                    </select>
                </div>
                <button type="submit" class="submit-btn">GET MY EXCLUSIVE DISCOUNT</button>
            </form>
        </div>

        <!-- Third View - Success Message -->
        <div id="successView" class="popup-view" style="display:none;">
            <div class="success-message">
                <h3>🎉 Congratulations!</h3>
                <p>Your exclusive discount code has been sent to your email!</p>
                <p class="discount-code">Use code: <strong>BF2024SPECIAL</strong></p>
                <a href="contact.php" class="contact-btn">Contact Us Now</a>
            </div>
        </div>
    </div>
</div>

<!-- Include Popup JavaScript -->
<script>
    <?php include 'js/promotion-popup.js'; ?>
</script>

<?php endif; ?>