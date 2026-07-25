            // INDEXPAGE 
            // HERO
document.addEventListener("DOMContentLoaded", function () {
    const hero = document.querySelector(".hero");
    const leftArrow = document.querySelector(".left-arrow");
    const rightArrow = document.querySelector(".right-arrow");

    // Images to switch between
    const images = [
        "./asset/hero-image-1.webp", // First image
        "./asset/hero-image-2.webp", // Second image (replace with the correct path)
        "./asset/hero-image-3.webp"
    ];

    let currentIndex = 0; // Start at first image

    // Hide left arrow initially
    leftArrow.style.display = "none";

    // Right arrow click event
    rightArrow.addEventListener("click", function () {
        if (currentIndex < images.length - 1) {
            currentIndex++; // Move to next image
            hero.style.backgroundImage = `url('${images[currentIndex]}')`;

            // Show left arrow since we moved forward
            leftArrow.style.display = "block";

            // Optionally hide right arrow if it's the last image
            if (currentIndex === images.length - 1) {
                rightArrow.style.display = "none";
            }
        }
    });

    // Left arrow click event
    leftArrow.addEventListener("click", function () {
        if (currentIndex > 0) {
            currentIndex--; // Move back to first image
            hero.style.backgroundImage = `url('${images[currentIndex]}')`;

            // Hide left arrow again when back to first image
            if (currentIndex === 0) {
                leftArrow.style.display = "none";
            }

            // Show right arrow again when going back
            rightArrow.style.display = "block";
        }
    });
});

            // SEARCH FUNCTION
document.addEventListener("DOMContentLoaded", function () {
    const search = document.querySelector('.search');
    const navSearch = document.querySelector('.navbar-search');
    const navBrand = document.querySelector('.navbar-brand');
    const navCA = document.querySelector('.navbar-cart-acc');
    const searchModal = document.querySelector('.navbar .modal-search');
    const searchInput = document.querySelector('.modal-search input');

    // Initial modal styles
    searchModal.style.position = "absolute";
    searchModal.style.top = "0";
    searchModal.style.left = "20px";
    searchModal.style.width = "calc(100% - 40px)";
    searchModal.style.height = "50px";
    searchModal.style.transform = "translateY(-100%)";
    searchModal.style.opacity = "0";
    searchModal.style.transition = "transform 0.3s ease-in-out, opacity 0.3s ease-in-out";
    searchModal.style.zIndex = "5";
    searchModal.style.display = "none"; // Initially hidden

    // MODAL OPEN
    function searchFunc() {
        searchModal.style.display = "flex"; // Make visible
        setTimeout(() => {
            searchModal.style.transform = "translateY(0)";
            searchModal.style.opacity = "1";
        }, 10); // Small delay to allow display change

        navSearch.style.display = 'none';
        navBrand.style.display = 'none';
        navCA.style.display = 'none';
        searchInput.focus();
    }

    // MODAL CLOSE WHEN CLICKING OUTSIDE
    function closeModal(event) {
        if (!searchModal.contains(event.target) && !search.contains(event.target)) {
            searchModal.style.transform = "translateY(-100%)"; // Animate back up
            searchModal.style.opacity = "0";

            setTimeout(() => {
                searchModal.style.display = "none"; // Hide after animation completes
                navSearch.style.display = 'flex';
                navBrand.style.display = 'flex';
                navCA.style.display = 'flex';
            }, 300); // Wait for transition to finish
        }
    }

    search.addEventListener('click', searchFunc);
    document.addEventListener('click', closeModal);
});

            //OPENING AND CLOSING HEADER
document.addEventListener("DOMContentLoaded", function () {
    const header = document.querySelector(".lookbook .header");
    const footerTitleWrap = document.querySelector(".footer-title-wrapper");

    let isSticky = true; // Track state to prevent flickering

    function handleScroll() {
        const footerRect = footerTitleWrap.getBoundingClientRect();
        const windowHeight = window.innerHeight;
        
        // Footer is fully in view when its top is within the viewport
        const footerFullyVisible = footerRect.top < windowHeight && footerRect.bottom > 0;

        if (footerFullyVisible && isSticky) {
            // If footer is fully visible and sticky is active, disable sticky
            isSticky = false;
            header.style.opacity = 0;

        } else if (!footerFullyVisible && !isSticky) {
            // If footer is NOT visible and sticky is disabled, enable sticky again
            isSticky = true;
            header.style.position = "sticky";
            header.style.opacity = 1;
        }
    }

    window.addEventListener("scroll", handleScroll);
});
            

            // PRODUCT PAGE
            // DROPDOWN
document.addEventListener("DOMContentLoaded", function () {
    const filterOptionsBtn = document.querySelector('.filter-options');
    const filterOptionsDrop = document.querySelector('.drop-filter-options');
    const sortOptionsBtn = document.querySelector('.sort-options');
    const sortOptionsDrop = document.querySelector('.drop-sort-options');

    let filterOpen = false;
    let sortOpen = false;

    // Smoothly show or hide dropdown
    function animateDropdown(dropdown, isOpen) {
        if (isOpen) {
            dropdown.style.display = 'block'; // Make it visible
            dropdown.style.opacity = 0;
            dropdown.style.transform = 'translateY(-10px)'; // Start position

            setTimeout(() => {
                dropdown.style.transition = 'opacity 0.3s ease-in-out, transform 0.3s ease-in-out';
                dropdown.style.opacity = 1;
                dropdown.style.transform = 'translateY(0)';
            }, 10); // Small delay for transition to take effect
        } else {
            dropdown.style.transition = 'opacity 0.3s ease-in-out, transform 0.3s ease-in-out';
            dropdown.style.opacity = 0;
            dropdown.style.transform = 'translateY(-10px)'; // Move up slightly

            setTimeout(() => {
                dropdown.style.display = 'none'; // Hide after transition
            }, 300); // Match transition duration
        }
    }

    // Toggle Dropdown
    function toggleDropdown(button, dropdown, isOpen) {
        isOpen = !isOpen;
        animateDropdown(dropdown, isOpen);

        // Rotate arrow smoothly
        const img = button.querySelector('img');
        if (img) {
            img.classList.toggle('rotate-up', isOpen);
            img.classList.toggle('rotate-down', !isOpen);
        }

        return isOpen;
    }

    // OPEN/CLOSE FILTER DROPDOWN
    function dropdownFilter() {
        filterOpen = toggleDropdown(filterOptionsBtn, filterOptionsDrop, filterOpen);
    }

    // OPEN/CLOSE SORT DROPDOWN
    function dropdownSort() {
        sortOpen = toggleDropdown(sortOptionsBtn, sortOptionsDrop, sortOpen);
    }

    // Add event listeners
    filterOptionsBtn.addEventListener('click', dropdownFilter);
    sortOptionsBtn.addEventListener('click', dropdownSort);

    // Function to update button text when an option is selected
    function updateButtonText(button, dropdown, defaultText) {
        dropdown.querySelectorAll('li').forEach(item => {
            item.addEventListener('click', function () {
                if (this.textContent.toLowerCase() !== 'reset') {
                    button.innerHTML = `${this.textContent} <img src="${button.querySelector('img').src}" alt="">`;
                } else {
                    button.innerHTML = `${defaultText} <img src="${button.querySelector('img').src}" alt="">`;
                }

                // Close the dropdown after selection
                animateDropdown(dropdown, false);

                if (button === sortOptionsBtn) {
                    sortOpen = false;
                    button.querySelector('img').classList.remove('rotate-up');
                    button.querySelector('img').classList.add('rotate-down');
                }
                if (button === filterOptionsBtn) {
                    filterOpen = false;
                    button.querySelector('img').classList.remove('rotate-up');
                    button.querySelector('img').classList.add('rotate-down');
                }
            });
        });
    }

    // Apply function to both dropdowns
    updateButtonText(sortOptionsBtn, sortOptionsDrop, "Sort By");
    updateButtonText(filterOptionsBtn, filterOptionsDrop, "Filters");
});



            // PRODUCT DETAILS PAGE
            // OPENING AND CLOSING PROD-INFO
document.addEventListener("DOMContentLoaded", function () {
    const header = document.querySelector(".product-details .navbar");
    const footerTitleWrap = document.querySelector(".product-details .footer-title-wrapper");

    let isSticky = true; // Track state to prevent flickering

    function handleScroll() {
        const footerRect = footerTitleWrap.getBoundingClientRect();
        const windowHeight = window.innerHeight;
        
        // Footer is fully in view when its top is within the viewport
        const footerFullyVisible = footerRect.top < windowHeight && footerRect.bottom > 0;

        if (footerFullyVisible && isSticky) {
            // If footer is fully visible and sticky is active, disable sticky
            isSticky = false;
            header.style.opacity = 0;

        } else if (!footerFullyVisible && !isSticky) {
            // If footer is NOT visible and sticky is disabled, enable sticky again
            isSticky = true;
            header.style.position = "fixed";
            header.style.opacity = 1;
        }
    }

    window.addEventListener("scroll", handleScroll);
});


            // DROPDOWN SIZE
document.addEventListener("DOMContentLoaded", function () {
    const materialBtn = document.querySelector('.product-material');
    const materialDrop = document.querySelector('.dropdown-material');
    const careDrop = document.querySelector('.dropdown-care');
    const sizeDrop = document.querySelector('.dropdown-size');
    const careBtn = document.querySelector('.product-care');
    const sizeBtn = document.querySelector('.product-size');

    let materialOpen = false;
    let careOpen = false;
    let sizeOpen = false;

    // Smoothly show or hide dropdown
    function animateDropdown(dropdown, isOpen) {
        if (isOpen) {
            dropdown.style.display = 'block'; // Make it visible
            dropdown.style.opacity = 0;
            dropdown.style.transform = 'translateY(-10px)'; // Start position

            setTimeout(() => {
                dropdown.style.transition = 'opacity 0.3s ease-in-out, transform 0.3s ease-in-out';
                dropdown.style.opacity = 1;
                dropdown.style.transform = 'translateY(0)';
            }, 10); // Small delay for transition to take effect
        } else {
            dropdown.style.transition = 'opacity 0.3s ease-in-out, transform 0.3s ease-in-out';
            dropdown.style.opacity = 0;
            dropdown.style.transform = 'translateY(-10px)'; // Move up slightly

            setTimeout(() => {
                dropdown.style.display = 'none'; // Hide after transition
            }, 300); // Match transition duration
        }
    }

    // Toggle Dropdown
    function toggleDropdown(button, dropdown, isOpen) {
        isOpen = !isOpen;
        animateDropdown(dropdown, isOpen);

        // Rotate arrow smoothly
        const img = button.querySelector('img');
        if (img) {
            img.classList.toggle('rotate-up', isOpen);
            img.classList.toggle('rotate-down', !isOpen);
        }

        return isOpen;
    }

    // Event Listeners
    materialBtn.addEventListener('click', function () {
        materialOpen = toggleDropdown(materialBtn, materialDrop, materialOpen);
    });

    careBtn.addEventListener('click', function () {
        careOpen = toggleDropdown(careBtn, careDrop, careOpen);
    });

    sizeBtn.addEventListener('click', function () {
        sizeOpen = toggleDropdown(sizeBtn, sizeDrop, sizeOpen);
    });
});


            // CHECKOUT PAGE
            // OPENING AND CLOSING PROD-INFO
document.addEventListener("DOMContentLoaded", function () {
    const header = document.querySelector(".checkout .navbar");
    const footerTitleWrap = document.querySelector(".checkout .footer-title-wrapper");

    let isSticky = true; // Track state to prevent flickering

    function handleScroll() {
        const footerRect = footerTitleWrap.getBoundingClientRect();
        const windowHeight = window.innerHeight;
        
        // Footer is fully in view when its top is within the viewport
        const footerFullyVisible = footerRect.top < windowHeight && footerRect.bottom > 0;

        if (footerFullyVisible && isSticky) {
            // If footer is fully visible and sticky is active, disable sticky
            isSticky = false;
            header.style.opacity = 0;

        } else if (!footerFullyVisible && !isSticky) {
            // If footer is NOT visible and sticky is disabled, enable sticky again
            isSticky = true;
            header.style.position = "fixed";
            header.style.opacity = 1;
        }
    }

    window.addEventListener("scroll", handleScroll);
});
            // DROPDOWN SIZE
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll('.size-wrap').forEach(sizeWrap => {
        const sizeBtn = sizeWrap.querySelector('.sizing');
        const sizeDrop = sizeWrap.querySelector('.dropdown-size');
        let isOpen = false; // Track state for each dropdown

        // Smoothly show or hide dropdown
        function animateDropdown(dropdown, isOpen) {
            if (isOpen) {
                dropdown.style.display = 'block';
                dropdown.style.opacity = 0;
                dropdown.style.transform = 'translateY(-10px)';

                setTimeout(() => {
                    dropdown.style.transition = 'opacity 0.3s ease-in-out, transform 0.3s ease-in-out';
                    dropdown.style.opacity = 1;
                    dropdown.style.transform = 'translateY(0)';
                }, 10);
            } else {
                dropdown.style.transition = 'opacity 0.3s ease-in-out, transform 0.3s ease-in-out';
                dropdown.style.opacity = 0;
                dropdown.style.transform = 'translateY(-10px)';

                setTimeout(() => {
                    dropdown.style.display = 'none';
                }, 300);
            }
        }

        // Toggle Dropdown
        function toggleDropdown(button, dropdown) {
            isOpen = !isOpen;
            animateDropdown(dropdown, isOpen);

            // Rotate arrow smoothly
            const img = button.querySelector('img');
            if (img) {
                img.classList.toggle('rotate-up', isOpen);
                img.classList.toggle('rotate-down', !isOpen);
            }
        }

        sizeBtn.addEventListener('click', function () {
            toggleDropdown(sizeBtn, sizeDrop);
        });

        // UPDATE TEXT FROM DROPDOWN WITHOUT REMOVING FLEX STYLE
        sizeDrop.querySelectorAll('li').forEach(item => {
            item.addEventListener('click', function () {
                let selectedSize = this.textContent.match(/\((.*?)\)/); // Extract size (M), (L), etc.

                if (selectedSize) {
                    sizeBtn.querySelectorAll('p')[1].textContent = `(${selectedSize[1]})`; // Update only second <p>
                }

                // Close the dropdown after selection
                animateDropdown(sizeDrop, false);
                isOpen = false; // Ensure local state is updated

                // Reset the image rotation
                const img = sizeBtn.querySelector('img');
                if (img) {
                    img.classList.remove('rotate-up');
                    img.classList.add('rotate-down');
                }
            });
        });
    });
});
            


            // DISCOUNT CODE BUTTON STYLE
document.addEventListener("DOMContentLoaded", function () {
    const discountInput = document.querySelector('.order .discount-wrap .input-box input');
    const discountLabel = document.querySelector('.order .discount-wrap .input-box label');
    const discountBtn = document.querySelector('.order .discount-wrap .discount-btn');

    function updateLabel() {
        if (discountInput.value.trim() !== '') {
            discountLabel.style.top = '5px';
            discountLabel.style.left = '12px';
            discountLabel.style.fontSize = '10px';
            discountLabel.style.color = '#292929';
            discountLabel.style.transform = 'none';

            // Change button style when input is filled
            discountBtn.style.backgroundColor = "#292929";
            discountBtn.style.color = "#fefef4";
            discountBtn.style.cursor = "pointer";
            discountBtn.style.pointerEvents = "auto";
        } else {
            discountLabel.style.top = '50%';
            discountLabel.style.left = '12px';
            discountLabel.style.transform = 'translateY(-50%)';
            discountLabel.style.fontSize = '14px';
            discountLabel.style.color = '#999';

            // Reset button style when input is empty
            discountBtn.style.backgroundColor = "";
            discountBtn.style.color = "";
            
        }
    }

    function handleFocus() {
        discountLabel.style.top = '5px';
        discountLabel.style.left = '12px';
        discountLabel.style.fontSize = '10px';
        discountLabel.style.color = '#292929';
        discountLabel.style.transform = 'none';
    }

    function handleBlur() {
        if (discountInput.value.trim() === '') {
            // Reset label when input is empty
            discountLabel.style.top = '50%';
            discountLabel.style.left = '12px';
            discountLabel.style.transform = 'translateY(-50%)';
            discountLabel.style.fontSize = '14px';
            discountLabel.style.color = '#999';

            // Reset button style
            discountBtn.style.backgroundColor = "";
            discountBtn.style.color = "";
        }
    }
    
    function discounttest(){
        console.log("clciked")
    }

    // Event Listeners
    discountInput.addEventListener('input', updateLabel);
    discountInput.addEventListener('focus', handleFocus);
    discountInput.addEventListener('blur', handleBlur);
    discountBtn.addEventListener('click', discounttest);

    updateLabel(); // Check initial state in case input is pre-filled
});


// document.getElementById("apply-discount").addEventListener("click", function () {
//     let email = document.getElementById("email").value.trim(); // Get email from billing section
//     let discountCode = document.getElementById("discount").value.trim();

//     if (!email) {
//         alert("Please enter your email in the billing section first.");
//         return;
//     }

//     fetch("apply_discount.php", {
//         method: "POST",
//         body: new URLSearchParams({ email: email, discount: discountCode }),
//         headers: { "Content-Type": "application/x-www-form-urlencoded" }
//     })
//     .then(response => response.json())
//     .then(data => {
//         document.getElementById("discount-message").textContent = data.message;
//         if (data.status === "success") {
//             // Apply discount to total price dynamically
//         }
//     });
// });

document.addEventListener("DOMContentLoaded", function () {
    document.getElementById("apply-discount").addEventListener("click", function () {
        console.log("Apply Discount button clicked");

        // Get input elements
        let emailInput = document.getElementById("email");
        let discountInput = document.getElementById("discount");
        let discountDisplay = document.querySelector(".discount-display");
        let discountMessage = document.getElementById("discount-message");
        let applyButton = document.getElementById("apply-discount");
        let totalPriceElement = document.getElementById("total-price"); // Get total price element

        if (!emailInput || !discountInput || !totalPriceElement) {
            alert("Required elements are missing.");
            return;
        }

        // Read input values
        let email = emailInput.value.trim();
        let discountCode = discountInput.value.trim();
        let totalPrice = parseFloat(totalPriceElement.textContent.replace("PHP ", "").replace(",", "")); // Get current total price

        console.log("Email entered:", email);
        console.log("Discount code entered:", discountCode);
        console.log("Current Total Price:", totalPrice);

        // ✅ Email format validation
        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!email) {
            alert("Please enter your email.");
            return;
        } else if (!emailPattern.test(email)) {
            alert("Please enter a valid email address.");
            return;
        }

        // ✅ Discount code validation
        if (!discountCode) {
            alert("Please enter a discount code.");
            return;
        } else if (discountCode.length < 3) {
            alert("Discount code must be at least 3 characters long.");
            return;
        }

        // ✅ Disable button to prevent multiple clicks
        applyButton.disabled = true;
        applyButton.textContent = "Applying...";

        // ✅ Send AJAX request to check discount
        fetch("apply_discount.php", {
            method: "POST",
            body: new URLSearchParams({ email: email, discount: discountCode, total_price: totalPrice }),
            headers: { "Content-Type": "application/x-www-form-urlencoded" }
        })
        .then(response => response.json())
        .then(data => {
            console.log("Server response:", data);

            discountMessage.style.color = "red"; // Default color for errors

            if (data.status === "success") {
                let discountAmount = data.discount_amount;
                let newTotalPrice = data.new_total_price;

                // ✅ Update UI elements instantly
                discountDisplay.textContent = `-PHP ${discountAmount.toFixed(2)}`;
                totalPriceElement.textContent = `PHP ${newTotalPrice}`; // Update total price in real-time
                discountMessage.textContent = "Discount applied successfully!";
                discountMessage.style.color = "green";
            } else if (data.status === "invalid_code") {
                discountMessage.textContent = "Invalid discount code. Please try again.";
                discountDisplay.textContent = "";
            } else if (data.status === "limit_reached") {
                discountMessage.textContent = "This discount code has reached its usage limit.";
                discountDisplay.textContent = "";
            } else {
                discountMessage.textContent = "Failed to apply discount. Please try again.";
                discountDisplay.textContent = "";
            }
        })
        .catch(error => {
            console.error("Error:", error);
            alert("Something went wrong. Please try again later.");
        })
        .finally(() => {
            // ✅ Re-enable button after response
            applyButton.disabled = false;
            applyButton.textContent = "APPLY";
        });
    });
});


















            






