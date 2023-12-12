// view_bakery_items.js

// JavaScript code for viewing bakery items

// Fetch and display initial bakery item data
fetchBakeryItems();

// Function to fetch and update bakery item data
function fetchBakeryItems() {
    fetch('get_bakery_items.php')
        .then(response => response.json())
        .then(data => displayBakeryItemData(data));
}

// Function to display bakery item data in a table
function displayBakeryItemData(bakeryItems) {
    const bakeryItemListDiv = document.getElementById('bakeryItemList');
    bakeryItemListDiv.innerHTML = ''; // Clear existing content

    // Check if there are bakery items to display
    if (bakeryItems.length === 0) {
        bakeryItemListDiv.textContent = 'No bakery items available.';
        return;
    }

    // Create a table and its header
    const table = document.createElement('table');
    table.classList.add('bakery-item-table');

    const headerRow = table.insertRow();
    createHeaderCell(headerRow, 'Name');
    createHeaderCell(headerRow, 'Type');
    createHeaderCell(headerRow, 'Price');
    createHeaderCell(headerRow, 'Actions');

    // Populate the table with bakery item data
    bakeryItems.forEach(item => {
        const row = table.insertRow();
        createCell(row, item.name);
        createCell(row, item.type);
        createCell(row, `$${item.price.toFixed(2)}`);

        // Create actions cell with edit/update/delete links
        const actionsCell = row.insertCell();
        const editLink = createLink('edit', item);
        const deleteLink = createLink('delete', item);
        actionsCell.appendChild(editLink);
        actionsCell.appendChild(deleteLink);
    });

    bakeryItemListDiv.appendChild(table);
}

// Function to create header cell in the table
function createHeaderCell(row, text) {
    const headerCell = document.createElement('th');
    headerCell.textContent = text;
    row.appendChild(headerCell);
}

// Function to create cell in the table
function createCell(row, text) {
    const cell = row.insertCell();
    cell.textContent = text;
}

// Function to create action links
function createLink(action, item) {
    const link = document.createElement('a');
    link.href = `${action}_bakery_item.html?item=${item.id}`;

    if (action === 'edit') {
        link.innerHTML = `<i class="fas fa-edit"></i> ${action}`;
        link.addEventListener('click', function (event) {
            event.preventDefault();
            // Pass itemId to the editBakeryItem function
            editBakeryItem(item.id);
        });
    } else if (action === 'delete') {
        link.innerHTML = `<i class="fas fa-trash-alt"></i> ${action}`;
        link.addEventListener('click', function (event) {
            event.preventDefault();
            // Redirect to delete_bakery_item.html or handle the delete logic here
            deleteBakeryItem(item.id);
        });
    }

    return link;
}

// Function to handle the edit logic
function editBakeryItem(itemId) {
    // Assuming you want to redirect to the edit_bakery_item.html page
    window.location.href = `edit_bakery_item.html?item=${itemId}`;
}

// Function to handle the delete logic
function deleteBakeryItem(itemId) {
    // Confirm if the user wants to delete the bakery item
    const confirmDelete = confirm("Are you sure you want to delete this bakery item?");

    if (confirmDelete) {
        // Send an AJAX request to delete_bakery_item.php
        fetch('delete_bakery_item.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `itemId=${itemId}`,
        })
            .then(response => response.text())
            .then(data => {
                // Display the result or handle it as needed
                alert(data);
                // Refresh the page or update the table
                fetchBakeryItems();
            })
            .catch(error => console.error('Error:', error));
    }
}
