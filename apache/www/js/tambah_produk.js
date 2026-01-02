// Upload Area Functionality
const uploadArea = document.getElementById('uploadArea');
const uploadContent = document.getElementById('uploadContent');
const fotoInput = document.getElementById('fotoInput');
const imagePreview = document.getElementById('imagePreview');

// Click to upload
uploadArea.addEventListener('click', () => {
fotoInput.click();
});

// File input change
fotoInput.addEventListener('change', function(e) {
    const file = e.target.files[0];
        if (file) {
            handleFile(file);
        }
});

// Drag & Drop
uploadArea.addEventListener('dragover', (e) => {
    e.preventDefault();
        uploadArea.classList.add('dragover');
});

uploadArea.addEventListener('dragleave', () => {
    uploadArea.classList.remove('dragover');
});

uploadArea.addEventListener('drop', (e) => {
    e.preventDefault();
    uploadArea.classList.remove('dragover');
            
        const file = e.dataTransfer.files[0];
            if (file && file.type.startsWith('image/')) {
                fotoInput.files = e.dataTransfer.files;
                handleFile(file);
            }
});

// Handle file preview
function handleFile(file) {
    const reader = new FileReader();
    reader.onload = function(e) {
        imagePreview.src = e.target.result;
        imagePreview.style.display = 'block';
        uploadContent.style.display = 'none';
    };
    reader.readAsDataURL(file);
}