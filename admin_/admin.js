
                                    // PRODUCT ---------------------------------------------
function attachSearchProdTable() {
    const searchInput = document.getElementById("product-search");
    const productBody = document.getElementById("product-body");

    if (searchInput) {
        searchInput.addEventListener("input", function () {
            let searchQuery = searchInput.value.trim();

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "product.php", true); // Call product.php
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

            xhr.onload = function () {
                if (xhr.status === 200) {
                    productBody.innerHTML = xhr.responseText; // Update only table body
                }
            };

            xhr.send("query=" + encodeURIComponent(searchQuery) + "&table=product");
        });
    }
}
function attachDropdownCategories() {
    const categoryBtn = document.querySelector('.product-categories');
    const categoryDrop = document.querySelector('.dropdown-categories');
    const categoryInput = document.getElementById('product-category'); // Get hidden input field

    let categoryOpen = false;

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
    function toggleDropdown(button, dropdown, isOpen) {
        isOpen = !isOpen;
        animateDropdown(dropdown, isOpen);

        const img = button.querySelector('img');
        if (img) {
            img.classList.toggle('rotate-up', isOpen);
            img.classList.toggle('rotate-down', !isOpen);
        }

        return isOpen;
    }

    // OPEN/CLOSE FILTER DROPDOWN
    function dropdownFilter() {
        categoryOpen = toggleDropdown(categoryBtn, categoryDrop, categoryOpen);
    }

    // Add event listeners
    categoryBtn.addEventListener('click', dropdownFilter);

    // Function to update button text when an option is selected
    function updateButtonText(button, dropdown, defaultText) {
        dropdown.querySelectorAll('li').forEach(item => {
            item.addEventListener('click', function (event) {
                event.preventDefault(); // Prevent default action

                let selectedValue = this.getAttribute('data-value'); // Get selected category value
                if (selectedValue) {
                    button.innerHTML = `${this.textContent} <img src="${button.querySelector('img').src}" alt="">`;
                    categoryInput.value = selectedValue; // Store value in hidden input field
                } else {
                    button.innerHTML = `${defaultText} <img src="${button.querySelector('img').src}" alt="">`;
                    categoryInput.value = ""; // Reset hidden input
                }

                // Close the dropdown after selection
                animateDropdown(dropdown, false);
                categoryOpen = false;
                button.querySelector('img').classList.remove('rotate-up');
                button.querySelector('img').classList.add('rotate-down');
            });
        });
    }

    // Apply function to dropdown
    updateButtonText(categoryBtn, categoryDrop, "Product Categories");
};

// PRODUCT PRICE VALIDATION FOR NUMBERS ONLY
document.querySelectorAll(".numeric-input").forEach(input => {
    input.addEventListener("input", function(event) {
        this.value = this.value.replace(/\D/g, ""); // Remove non-numeric characters
    });
});



// AUTOMATIC QUANTITY
document.addEventListener("DOMContentLoaded", function () {
    const sizeInputs = document.querySelectorAll(".wrap-grid input");
    const quantityDisplay = document.getElementById("quantity");
    const totalQuantityInput = document.getElementById("total-quantity");

    // Function to update the total quantity
    function updateTotalQuantity() {
        let total = 0;

        sizeInputs.forEach(input => {
            const value = parseInt(input.value) || 0; // Convert input to number, default to 0
            total += value;
        });

        quantityDisplay.textContent = total; // Update total quantity display
        totalQuantityInput.value = total; // Update hidden input with total quantity
    }

    // Function to allow only numeric values
    function allowOnlyNumbers(event) {
        let inputValue = event.target.value;
        event.target.value = inputValue.replace(/\D/g, ""); // \D means any non-digit character
    }

    // Add event listeners to size inputs
    sizeInputs.forEach(input => {
        input.addEventListener("input", updateTotalQuantity); // Update total quantity
        input.addEventListener("input", allowOnlyNumbers); // Restrict to numbers only
    });

    // ✅ **Run once on page load to set the correct total quantity**
    updateTotalQuantity();
});

    // SELECTED IMAGE FOR ADDING PRODUCTS
function selectedImagePreview() {
    const fileInput = document.getElementById("product_image-add");
    const previewContainer = document.getElementById("image-preview-add");
    let selectedFiles = [];

    fileInput.addEventListener("change", function (event) {
        const files = Array.from(event.target.files);

        // Append only new files without resetting previous selections
        selectedFiles.push(...files);

        updatePreview();
    });

    function updatePreview() {
        // Clear previous preview
        previewContainer.innerHTML = "";

        selectedFiles.forEach((file, index) => {
            const imgWrapper = document.createElement("div");
            imgWrapper.style.display = "inline-block";
            imgWrapper.style.position = "relative";
            imgWrapper.style.margin = "5px";

            const imgElement = document.createElement("img");
            imgElement.src = URL.createObjectURL(file);
            imgElement.style.width = "100px";
            imgElement.style.border = "1px solid #ccc";

            // Create Remove Button
            const removeButton = document.createElement("button");
            removeButton.innerText = "✖";
            removeButton.style.position = "absolute";
            removeButton.style.top = "0";
            removeButton.style.right = "0";
            removeButton.style.background = "red";
            removeButton.style.color = "white";
            removeButton.style.border = "none";
            removeButton.style.cursor = "pointer";
            removeButton.style.fontSize = "12px";
            removeButton.style.borderRadius = "50%";
            removeButton.style.width = "20px";
            removeButton.style.height = "20px";

            removeButton.addEventListener("click", function () {
                removeImage(index);
            });

            imgWrapper.appendChild(imgElement);
            imgWrapper.appendChild(removeButton);
            previewContainer.appendChild(imgWrapper);
        });

        // Update FileList after removing
        updateFileInput();
    }

    function removeImage(index) {
        selectedFiles.splice(index, 1); // Remove the selected file
        updatePreview(); // Refresh the preview
    }

    function updateFileInput() {
        const dataTransfer = new DataTransfer();
        selectedFiles.forEach(file => dataTransfer.items.add(file));
        fileInput.files = dataTransfer.files;
    }
};
// DELETE V.2
// function attachDeleteProduct() {
//     document.querySelector(".categories-content").addEventListener("click", function (event) {
//         if (event.target.classList.contains("product-delete-btn")) {
//             const productId = event.target.getAttribute("data-id");

//             if (!confirm("Are you sure you want to delete this product?")) {
//                 return;
//             }

//             deleteProduct(productId);
//         }
//     });
// }

// // ✅ DELETE PRODUCT FUNCTION (AJAX DELETE WITHOUT REFRESH)
// function deleteProduct(productId) {
//     fetch("product-delete.php", {
//         method: "POST",
//         headers: { "Content-Type": "application/x-www-form-urlencoded" },
//         body: "delete_id=" + encodeURIComponent(productId)
//     })
//     .then(response => response.json())
//     .then(data => {
//         if (data.success) {
//             alert(data.message); // ✅ Show success message
//             loadProducts(); // ✅ Reload product table dynamically
//         } else {
//             alert(data.message); // ✅ Show error message
//         }
//     })
//     .catch(error => console.error("Error deleting product:", error));
// }

// // ✅ FUNCTION TO RELOAD PRODUCT TABLE
// function loadProducts() {
//     fetch("product.php")
//     .then(response => response.text())
//     .then(data => {
//         document.querySelector(".categories-content").innerHTML = data; // ✅ Reload table
//         attachDeleteProduct(); // ✅ Ensure delete works after reload
//     })
//     .catch(error => console.error("Error loading products:", error));
// }

function attachDeleteProduct() {
    const contentContainer = document.querySelector(".categories-content");
    
    if (!contentContainer) return; // ✅ Ensure container exists

    // ✅ Remove existing event listener before adding a new one
    contentContainer.removeEventListener("click", handleDeleteClick);
    contentContainer.addEventListener("click", handleDeleteClick);
}

// ✅ Handle delete confirmation & AJAX request
function handleDeleteClick(event) {
    if (event.target.classList.contains("product-delete-btn")) {
        const productId = event.target.getAttribute("data-id");

        if (!confirm("Are you sure you want to delete this product?")) {
            return;
        }

        deleteProduct(productId);
    }
}

// ✅ DELETE PRODUCT FUNCTION (AJAX DELETE WITHOUT REFRESH)
function deleteProduct(productId) {
    fetch("product-delete.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "delete_id=" + encodeURIComponent(productId)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message); // ✅ Show success message
            loadProducts(); // ✅ Reload product table dynamically
        } else {
            alert(data.message); // ✅ Show error message
        }
    })
    .catch(error => console.error("Error deleting product:", error));
}

// ✅ FUNCTION TO RELOAD PRODUCT TABLE
function loadProducts() {
    fetch("product.php")
    .then(response => response.text())
    .then(data => {
        document.querySelector(".categories-content").innerHTML = data; // ✅ Reload table
        attachDeleteProduct(); // ✅ Reattach delete function after reload
        attachSearchProdTable();
    })
    .catch(error => console.error("Error loading products:", error));
}











// IMAGE PREVIEW FOR EDITTING PRODUCTS
document.addEventListener("DOMContentLoaded", function () {
    const fileInput = document.getElementById("product_image");
    const previewContainer = document.getElementById("image-preview");
    let selectedFiles = [];
    let existingImages = new Set(); // Track existing images

    /** ✅ 1. Load existing images & attach remove event */
    document.querySelectorAll(".existing-image").forEach((imgWrapper) => {
        const removeBtn = imgWrapper.querySelector(".remove-btn");
        const imgName = removeBtn.dataset.image;

        if (imgName) {
            existingImages.add(imgName);
        }

        removeBtn.addEventListener("click", function () {
            removeExistingImage(imgName, imgWrapper);
        });

        applyRemoveButtonStyles(removeBtn); // ✅ Apply styles to existing remove button
    });

    /** ✅ 2. Handle new file selection */
    fileInput.addEventListener("change", function (event) {
        const files = Array.from(event.target.files);

        // Append new files without overriding previous selections
        files.forEach(file => {
            if (!selectedFiles.some(existingFile => existingFile.name === file.name)) {
                selectedFiles.push(file);
            }
        });

        updatePreview();
    });

    /** ✅ 3. Update image preview */
    function updatePreview() {
        // ✅ Only clear new images, but KEEP existing ones
        previewContainer.querySelectorAll(".image-preview").forEach(el => el.remove());
    
        selectedFiles.forEach((file, index) => {
            if (!file) return;
    
            const imgWrapper = document.createElement("div");
            imgWrapper.classList.add("image-preview");
            imgWrapper.style.display = "inline-block";
            imgWrapper.style.position = "relative";
            imgWrapper.style.margin = "5px";
    
            const imgElement = document.createElement("img");
            imgElement.src = URL.createObjectURL(file);
            imgElement.style.width = "100px";
            imgElement.style.border = "1px solid #ccc";
    
            // ✅ Remove button
            const removeButton = document.createElement("button");
            removeButton.innerText = "✖";
            removeButton.classList.add("remove-btn");
            applyRemoveButtonStyles(removeButton); // ✅ Apply styles to new remove button
    
            removeButton.addEventListener("click", function () {
                removeNewImage(index);
            });
    
            imgWrapper.appendChild(imgElement);
            imgWrapper.appendChild(removeButton);
            previewContainer.appendChild(imgWrapper);
        });
    
        updateFileInput();
    }

    /** ✅ 4. Remove new images */
    function removeNewImage(index) {
        selectedFiles.splice(index, 1);
        updatePreview();
    }

    /** ✅ 5. Remove existing images from DB & folder */
function removeExistingImage(imageName, imgWrapper) {
    // ✅ Count remaining images (excluding the one to be removed)
    if (existingImages.size <= 1) {
        alert("You must have at least one product image.");
        return; // Prevent deletion
    }

    fetch("delete-image.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "image=" + encodeURIComponent(imageName)
    })
    .then(response => response.text())
    .then(data => {
        if (data.trim() === "success") {
            existingImages.delete(imageName);
            imgWrapper.remove();
        } else {
            alert("Failed to delete image. Try again.");
        }
    })
    .catch(error => console.error("Error:", error));
}

    /** ✅ 6. Display existing images properly */
    function displayExistingImages() {
        if (previewContainer.querySelector(".existing-image")) return; // ✅ Prevent duplicates
    
        existingImages.forEach((image) => {
            if (!image || image === "undefined") return;
    
            const imgWrapper = document.createElement("div");
            imgWrapper.classList.add("existing-image");
            imgWrapper.style.display = "inline-block";
            imgWrapper.style.position = "relative";
            imgWrapper.style.margin = "5px";
    
            const imgElement = document.createElement("img");
            imgElement.src = "../uploads/" + image;
            imgElement.style.width = "100px";
            imgElement.style.border = "1px solid #ccc";
    
            // ✅ Remove button
            const removeButton = document.createElement("button");
            removeButton.innerText = "✖";
            removeButton.classList.add("remove-btn");
            removeButton.dataset.image = image;
            applyRemoveButtonStyles(removeButton); // ✅ Apply styles to existing remove button
    
            removeButton.addEventListener("click", function () {
                removeExistingImage(image, imgWrapper);
            });
    
            imgWrapper.appendChild(imgElement);
            imgWrapper.appendChild(removeButton);
            previewContainer.appendChild(imgWrapper);
        });
    }

    /** ✅ 7. Apply consistent styles to remove buttons */
    function applyRemoveButtonStyles(button) {
        button.style.position = "absolute";
        button.style.top = "0";
        button.style.right = "0";
        button.style.background = "red";
        button.style.color = "white";
        button.style.border = "none";
        button.style.cursor = "pointer";
        button.style.fontSize = "12px";
        button.style.borderRadius = "50%";
        button.style.width = "20px";
        button.style.height = "20px";
    }

    /** ✅ 8. Update input field for new images */
    function updateFileInput() {
        const dataTransfer = new DataTransfer();
        selectedFiles.forEach(file => dataTransfer.items.add(file));
        fileInput.files = dataTransfer.files;
    }

    // ✅ Load existing images initially
    displayExistingImages();
});

// DROPDOWN CATEGORIES FOR PRODUCT EDIT
function attachDropdownCategoriesEdit() {
    const categoryBtn = document.querySelector('.product-categories');
    const categoryDrop = document.querySelector('.dropdown-categories');
    const categoryInput = document.getElementById('product-category'); // Hidden input field
    const categoryItems = categoryDrop.querySelectorAll('li');

    let categoryOpen = false;
    let existingCategory = categoryInput.value.trim(); // Get existing category from hidden input

    // ✅ Set the button text to the existing category when editing
    function initializeDropdown() {
        let matchedCategory = false;

        categoryItems.forEach(item => {
            let categoryValue = item.getAttribute('data-value').trim();

            if (categoryValue === existingCategory) {
                categoryBtn.innerHTML = `${item.textContent} <img src="${categoryBtn.querySelector('img').src}" alt="">`;
                item.classList.add("selected-category");
                matchedCategory = true;
            }
        });

        // ✅ If no category is matched, keep default text
        if (!matchedCategory) {
            categoryBtn.innerHTML = ` ${existingCategory || "Product Categories"} <img src="${categoryBtn.querySelector('img').src}" alt="">`;
        }
    }

    // ✅ Smooth animation for dropdown open/close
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

    // ✅ Toggle Dropdown
    function toggleDropdown() {
        categoryOpen = !categoryOpen;
        animateDropdown(categoryDrop, categoryOpen);

        const img = categoryBtn.querySelector('img');
        if (img) {
            img.classList.toggle('rotate-up', categoryOpen);
            img.classList.toggle('rotate-down', !categoryOpen);
        }
    }

    // ✅ Function to update selection when clicking a category
    function updateCategorySelection(event) {
        event.preventDefault();

        let selectedValue = this.getAttribute('data-value');
        if (selectedValue) {
            categoryBtn.innerHTML = `${this.textContent} <img src="${categoryBtn.querySelector('img').src}" alt="">`;
            categoryInput.value = selectedValue;

            // Remove previous selection and highlight the new one
            categoryItems.forEach(i => i.classList.remove("selected-category"));
            this.classList.add("selected-category");
        }

        // Close dropdown after selection
        animateDropdown(categoryDrop, false);
        categoryOpen = false;
        categoryBtn.querySelector('img').classList.remove('rotate-up');
        categoryBtn.querySelector('img').classList.add('rotate-down');
    }

    // ✅ Apply event listeners
    categoryBtn.addEventListener('click', toggleDropdown);
    categoryItems.forEach(item => item.addEventListener('click', updateCategorySelection));

    // ✅ Initialize dropdown with existing category on page load
    initializeDropdown();
}

                                    // LOOKBOOK---------------------------- 

// LOOKBOOK PRODUCTS
function attachSearchLookbookTable() {
    const searchInput = document.getElementById("lookbok-product-search");
    const lookbookBody = document.getElementById("lookbook-prod-body");

    if (searchInput) {
        searchInput.addEventListener("input", function () {
            let searchQuery = searchInput.value.trim();

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "function.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

            xhr.onload = function () {
                if (xhr.status === 200) {
                    lookbookBody.innerHTML = xhr.responseText;

                    // ✅ Reattach event listeners after table update
                    attachLookbookButtons(); 
                }
            };

            xhr.send("query=" + encodeURIComponent(searchQuery) + "&table=lookbook");
        });
    }
}


function attachDropdownLookbookSeason() {
    const seasonBtn = document.querySelector('.lookbook-season-prod');
    const seasonDrop = document.querySelector('.dropdown-season-prod');
    const seasonInput = document.getElementById('season-prod'); // Hidden input field

    let seasonOpen = false;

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
    function toggleDropdown(button, dropdown, isOpen) {
        isOpen = !isOpen;
        animateDropdown(dropdown, isOpen);

        const img = button.querySelector('img');
        if (img) {
            img.classList.toggle('rotate-up', isOpen);
            img.classList.toggle('rotate-down', !isOpen);
        }

        return isOpen;
    }

    // OPEN/CLOSE DROPDOWN
    function dropdownFilter() {
        seasonOpen = toggleDropdown(seasonBtn, seasonDrop, seasonOpen);
    }

    // Add event listener to open/close dropdown
    seasonBtn.addEventListener('click', dropdownFilter);

    // Function to update button text when an option is selected
    function updateButtonText(button, dropdown, defaultText) {
        dropdown.querySelectorAll('li').forEach(item => {
            item.addEventListener('click', function (event) {
                event.preventDefault(); // Prevent default action

                let selectedValue = this.getAttribute('data-value'); // Get selected season value
                if (selectedValue) {
                    button.innerHTML = `${this.textContent} <img src="${button.querySelector('img').src}" alt="">`;
                    seasonInput.value = selectedValue; // Store value in hidden input field
                } else {
                    button.innerHTML = `${defaultText} <img src="${button.querySelector('img').src}" alt="">`;
                    seasonInput.value = ""; // Reset hidden input
                }

                // Close the dropdown after selection
                animateDropdown(dropdown, false);
                seasonOpen = false;
                button.querySelector('img').classList.remove('rotate-up');
                button.querySelector('img').classList.add('rotate-down');
            });
        });
    }

    // Apply function to dropdown
    updateButtonText(seasonBtn, seasonDrop, "Lookbook Season");
};

// DELETE LOOKBOOK PRODUCTS
function attachLookbookButtons() {
    document.querySelectorAll(".nav-remove-lookbook-btn").forEach(button => {
        button.addEventListener("click", function () {
            const productId = this.getAttribute("data-id");

            if (!confirm("Are you sure you want to remove this product from the Lookbook?")) return;

            fetch("lookbook-remove-prod.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: "product_id=" + productId
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert("Product removed from Lookbook successfully!");

                    // ✅ Find the row and remove it
                    let row = document.getElementById("row-" + productId);
                    let tableBody = row.parentNode; // Get the table body

                    // ✅ Clone the row and remove the old one
                    let newRow = row.cloneNode(true);
                    row.remove();

                    // ✅ Update the new row to have the "ADD TO LOOKBOOK" button
                    newRow.querySelector(".nav-remove-lookbook-btn").remove(); // Remove "Remove" button
                    
                    let addForm = document.createElement("form");
                    addForm.method = "post";
                    addForm.style.display = "inline";
                    addForm.innerHTML = `
                        <input type="hidden" name="nav-add-lookbook-id" value="${productId}">
                        <button type="submit" class="nav-add-lookbook-btn" name="nav-add-lookbook-btn">ADD TO LOOKBOOK</button>
                    `;
                    
                    newRow.querySelector("td:last-child").appendChild(addForm); // Append button
                    newRow.querySelector("td:nth-child(3)").innerText = "Not in Lookbook"; // Update status

                    // ✅ Append the updated row to the bottom of the table
                    tableBody.appendChild(newRow);
                } else {
                    alert("Error: " + data.message);
                }
            })
            .catch(error => console.error("Error removing product from Lookbook:", error));
        });
    });
}

                                    // LOOKBOOK SEASON---------------------------- 

function attachSearchSeasonTable() {
    const searchInput = document.getElementById("lookbook-season-search");
    const lookbookBody = document.getElementById("lookbook-season-body");

    if (searchInput) {
        searchInput.addEventListener("input", function () {
            let searchQuery = searchInput.value.trim();

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "lookbook-season.php", true); // Call lookbook-season.php
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

            xhr.onload = function () {
                if (xhr.status === 200) {
                    lookbookBody.innerHTML = xhr.responseText; // ✅ Update only Lookbook table body
                    
                }
            };

            xhr.send("query=" + encodeURIComponent(searchQuery) + "&table=lookbook-season"); // ✅ Send search query
        });
    }
}


function attachDropdownActiveStatus() {
    const activeBtn = document.querySelector('.active-status-btn'); // Button
    const activeDrop = document.querySelector('.active-status-dropdown'); // Dropdown
    const activeInput = document.getElementById('is_active'); // Hidden input

    let activeOpen = false;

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
    function toggleDropdown(button, dropdown, isOpen) {
        isOpen = !isOpen;
        animateDropdown(dropdown, isOpen);

        const img = button.querySelector('img');
        if (img) {
            img.classList.toggle('rotate-up', isOpen);
            img.classList.toggle('rotate-down', !isOpen);
        }

        return isOpen;
    }

    // OPEN/CLOSE DROPDOWN
    function dropdownFilter() {
        activeOpen = toggleDropdown(activeBtn, activeDrop, activeOpen);
    }

    // Add event listeners
    activeBtn.addEventListener('click', dropdownFilter);

    // Function to update button text when an option is selected
    function updateButtonText(button, dropdown, defaultText) {
        dropdown.querySelectorAll('li').forEach(item => {
            item.addEventListener('click', function (event) {
                event.preventDefault(); // Prevent default action

                let selectedValue = this.getAttribute('data-value'); // Get selected status
                if (selectedValue) {
                    button.innerHTML = `${this.textContent} <img src="${button.querySelector('img').src}" alt="">`;
                    activeInput.value = selectedValue; // Store value in hidden input
                } else {
                    button.innerHTML = `${defaultText} <img src="${button.querySelector('img').src}" alt="">`;
                    activeInput.value = ""; // Reset hidden input
                }

                // Close the dropdown after selection
                animateDropdown(dropdown, false);
                activeOpen = false;
                button.querySelector('img').classList.remove('rotate-up');
                button.querySelector('img').classList.add('rotate-down');
            });
        });
    }

    // Apply function to dropdown
    updateButtonText(activeBtn, activeDrop, "Active Status");
}

// DELETE FUNCTION FOR SEASON
function attachDeleteLookbookSeason() {
    const categoriesContent = document.querySelector(".categories-content");

    // ✅ Remove existing event listener to prevent duplication
    categoriesContent.removeEventListener("click", handleLookbookSeasonDelete);
    categoriesContent.addEventListener("click", handleLookbookSeasonDelete);
}

// ✅ Separate function to handle delete event
function handleLookbookSeasonDelete(event) {
    if (event.target.classList.contains("lookbook-season-delete-btn")) {
        const seasonId = event.target.getAttribute("data-id");

        if (!confirm("Are you sure you want to delete this season?")) {
            return;
        }

        deleteLookbookSeason(seasonId);
    }
}

// ✅ DELETE LOOKBOOK SEASON FUNCTION (AJAX DELETE WITHOUT REFRESH)
function deleteLookbookSeason(seasonId) {
    fetch("lookbook-season-delete.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "delete_id=" + encodeURIComponent(seasonId)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message); // ✅ Show success message
            loadLookbookSeasons(); // ✅ Reload Lookbook Season table dynamically
        } else {
            alert(data.message); // ✅ Show error message
        }
    })
    .catch(error => console.error("Error deleting season:", error));
}

// ✅ FUNCTION TO RELOAD LOOKBOOK SEASON TABLE
function loadLookbookSeasons() {
    fetch("lookbook-season.php")
    .then(response => response.text())
    .then(data => {
        document.querySelector(".categories-content").innerHTML = data; // ✅ Reload table
        attachDeleteLookbookSeason(); // ✅ Reattach delete event only once
        attachSearchSeasonTable();
    })
    .catch(error => console.error("Error loading lookbook seasons:", error));
}



// DELETE FUNCTION FOR DISCOUNT
function attachDeleteDiscount() {
    const categoriesContent = document.querySelector(".categories-content");

    // ✅ Remove existing event listener to prevent duplication
    categoriesContent.removeEventListener("click", handleDeleteDiscount);
    categoriesContent.addEventListener("click", handleDeleteDiscount);
}

// ✅ Separate function to handle delete event
function handleDeleteDiscount(event) {
    if (event.target.classList.contains("discount-delete-btn")) {
        const discountId = event.target.getAttribute("data-id");

        if (!confirm("Are you sure you want to delete this season?")) {
            return;
        }

        DeleteDiscount(discountId);
    }
}

// ✅ DELETE LOOKBOOK SEASON FUNCTION (AJAX DELETE WITHOUT REFRESH)
function DeleteDiscount(discountId) {
    fetch("discount-delete.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "delete_id=" + encodeURIComponent(discountId)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message); // ✅ Show success message
            loadDiscount(); // ✅ Reload Lookbook Season table dynamically
        } else {
            alert(data.message); // ✅ Show error message
        }
    })
    .catch(error => console.error("Error deleting season:", error));
}

// ✅ FUNCTION TO RELOAD LOOKBOOK SEASON TABLE
function loadDiscount() {
    fetch("discount.php")
    .then(response => response.text())
    .then(data => {
        document.querySelector(".categories-content").innerHTML = data; // ✅ Reload table
        attachDeleteDiscount(); // ✅ Reattach delete event only once
        attachSearchDiscountTable();
        setupModal(".nav-button", ".view-usage", ".modal-overlay", ".modal-close");
    })
    .catch(error => console.error("Error loading lookbook seasons:", error));
}


function attachSearchDiscountTable() {
    const searchInput = document.getElementById("discount-search");
    const discountBody = document.getElementById("discount-body");

    if (searchInput) {
        searchInput.addEventListener("input", function () {
            let searchQuery = searchInput.value.trim();

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "discount.php", true); // Call lookbook-season.php
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

            xhr.onload = function () {
                if (xhr.status === 200) {
                    discountBody.innerHTML = xhr.responseText; // ✅ Update only Lookbook table body
                    
                }
            };

            xhr.send("query=" + encodeURIComponent(searchQuery) + "&table=discount"); // ✅ Send search query
        });
    }
}



function attachSearchUsageTable() {
    const searchInput = document.getElementById("usage-search");
    const usageBody = document.getElementById("view-usage-body");

    if (searchInput) {
        searchInput.addEventListener("input", function () {
            let searchQuery = searchInput.value.trim();

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "discount.php", true); // ✅ Still calls discount.php
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

            xhr.onload = function () {
                if (xhr.status === 200) {
                    usageBody.innerHTML = xhr.responseText; // ✅ Update only the discount usage table body
                }
            };

            xhr.send("query=" + encodeURIComponent(searchQuery) + "&table=usage"); // ✅ Specify table type
        });
    }
}

document.addEventListener("DOMContentLoaded", function () {
    const viewUsageBtn = document.querySelector(".nav-button");
    const modal = document.querySelector(".view-usage");
    const modalOverlay = document.querySelector(".modal-overlay");
    const closeModalBtn = document.querySelector(".modal-close");

    // ✅ Open Modal when "View Code Usage" is clicked
    viewUsageBtn.addEventListener("click", function () {
        modal.style.display = "block";
        modalOverlay.style.display = "block";
    });

    // ✅ Close Modal when "×" button is clicked
    closeModalBtn.addEventListener("click", function () {
        modal.style.display = "none";
        modalOverlay.style.display = "none";
    });

    // ✅ Close Modal when clicking outside of it
    modalOverlay.addEventListener("click", function () {
        modal.style.display = "none";
        modalOverlay.style.display = "none";
    });
});


function setupModal(triggerSelector, modalSelector, overlaySelector, closeSelector) {
    const triggerBtn = document.querySelector(triggerSelector);
    const modal = document.querySelector(modalSelector);
    const modalOverlay = document.querySelector(overlaySelector);
    const closeModalBtn = document.querySelector(closeSelector);

    if (!triggerBtn || !modal || !modalOverlay || !closeModalBtn) {
        console.error("Modal elements not found.");
        return;
    }

    // ✅ Open Modal when trigger button is clicked
    triggerBtn.addEventListener("click", function () {
        modal.style.display = "block";
        modalOverlay.style.display = "block";
    });

    // ✅ Close Modal when "×" button is clicked
    closeModalBtn.addEventListener("click", function () {
        modal.style.display = "none";
        modalOverlay.style.display = "none";
    });

    // ✅ Close Modal when clicking outside of it
    modalOverlay.addEventListener("click", function () {
        modal.style.display = "none";
        modalOverlay.style.display = "none";
    });
}















































function keepModalOpenUntilErrorDisappears(modalSelector, overlaySelector, messageSelector) {
    const message = document.querySelector(messageSelector);
    const modal = document.querySelector(modalSelector);
    const overlay = document.querySelector(overlaySelector);

    if (message) {
        console.log(`✅ Error message detected in ${modalSelector}. Keeping modal open...`);

        // ✅ Ensure modal stays open while error message is visible
        modal.style.display = 'block';
        overlay.style.display = 'block';
        document.body.style.overflow = 'hidden';

        // ✅ Wait 2 seconds, then fade out and remove message
        setTimeout(() => {
            message.style.opacity = '0';
            setTimeout(() => {
                message.remove();
                console.log(`✅ Error message removed from ${modalSelector}.`);
                // ✅ Keep modal open even after error message disappears
            }, 200); // ✅ Remove after fade-out completes
        }, 2000);
    } else {
        console.log(`❌ No error message found in ${modalSelector}.`);
    }
}

function keepModalOpenUntilMessageDisappears(modalSelector, overlaySelector, messageSelector, closeModalAfter = true) {
    const message = document.querySelector(messageSelector);
    const modal = document.querySelector(modalSelector);
    const overlay = document.querySelector(overlaySelector);

    if (message) {
        console.log(`✅ Message detected in ${modalSelector}. Keeping modal open...`);

        // ✅ Ensure modal stays open while message is visible
        modal.style.display = 'block';
        overlay.style.display = 'block';
        document.body.style.overflow = 'hidden';

        // ✅ Wait 2 seconds, then fade out and remove message
        setTimeout(() => {
            message.style.opacity = '0';
            setTimeout(() => {
                message.remove();
                console.log(`✅ Message removed from ${modalSelector}.`);
                
                // ✅ Close modal only if it's a success message
                if (closeModalAfter) {
                    modal.style.display = 'none';
                    overlay.style.display = 'none';
                    document.body.style.overflow = 'auto';
                    console.log(`✅ Modal ${modalSelector} closed.`);
                }
            }, 200); // ✅ Remove after fade-out completes
        }, 2000);
    } else {
        console.log(`❌ No message found in ${modalSelector}.`);
    }
}


function loadPage(url) {
    fetch(url)
        .then(response => response.text())
        .then(data => {
            document.querySelector(".categories-content").innerHTML = data; // ✅ Replace content
        })
        .catch(error => console.error("Error loading page:", error));
}



    // function refreshProductTable() {
    //     let xhr = new XMLHttpRequest();
    //     xhr.open("POST", "product.php", true); // Fetch latest table data
    //     xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    
    //     xhr.onload = function () {
    //         if (xhr.status === 200) {
    //             document.getElementById("product-body").innerHTML = xhr.responseText; // Replace table content
    //         }
    //     };
    
    //     xhr.send(); // No conditions, always fetch latest table
    // }
    
    // // Auto-refresh the table every 1 seconds
    // setInterval(refreshProductTable, 1000);



//  ERROR SAKSES MESSAGE FADE
document.addEventListener("DOMContentLoaded", function () {
    setTimeout(() => {
        document.querySelectorAll('.error-msg, .sakses-msg').forEach(msg => {
            msg.style.opacity = '0';
            setTimeout(() => msg.remove(), 500); // Wait for fade-out before removing
        });
    }, 5000); // Remove messages after 5 seconds
});