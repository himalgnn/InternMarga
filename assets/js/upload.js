if (document.getElementById('file-upload')) {
    const fileInput = document.getElementById('file-upload');
    const fileNameDisplay = document.getElementById('file-name');
    const fileErrorDisplay = document.getElementById('file-error');
    const uploadedImage = document.getElementById('uploaded-image');
    const dropZone = document.getElementById('drop-zone');

    const allowedTypes = ['image/png', 'image/jpeg', 'image/jpg'];
    const maxSize = 5 * 1024 * 1024; // 5MB in bytes

    const handleFile = (file) => {
        uploadedImage.src = '/internmarga/assets/img/fileicon.svg'; // Clear previous preview and display file icon
        fileErrorDisplay.textContent = ''; // Clear any previous error messages
        fileNameDisplay.textContent = ''; // Clear any previous file name

        if (!file) {
            fileNameDisplay.textContent = 'No file chosen';
            return;
        }

        if (!allowedTypes.includes(file.type)) {
            fileErrorDisplay.textContent = 'Invalid file type. Only PNG and JPG are allowed.';
            fileInput.value = ''; // Reset file input
            return;
        }

        if (file.size > maxSize) {
            fileErrorDisplay.textContent = 'File size exceeds 5MB. Please upload a smaller file.';
            fileInput.value = ''; // Reset file input
            return;
        }

        fileNameDisplay.textContent = `Selected file: ${file.name}`;
        uploadedImage.src = URL.createObjectURL(file); // Display preview
    };

    // File input change event
    fileInput.addEventListener('change', () => {
        handleFile(fileInput.files[0]);
    });

    // Drag-and-drop functionality
    if (dropZone) {
        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.classList.add('border-blue-600', 'bg-blue-100'); // Add visual indicator
        });

        dropZone.addEventListener('dragleave', () => {
            dropZone.classList.remove('border-blue-600', 'bg-blue-100'); // Remove visual indicator
        });

        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.classList.remove('border-blue-600', 'bg-blue-100'); // Remove visual indicator

            const files = e.dataTransfer.files;
            if (files.length > 0) {
                handleFile(files[0]);
                fileInput.files = files; // Sync dropped file with input
            }
        });
    }
}
