// Fungsi utama untuk ambil data dari API komen
async function fetchComments() {
    try {
        const response = await fetch('https://jsonplaceholder.typicode.com/comment');
        
        if (!response.ok) {
            throw new Error('Gagal sambung ke server');
        }

        const data = await response.json();
        
       
        console.log("Data berjaya ditarik:", data);

        
        displayComments(data);

    } catch (error) {
        console.error(error);
        const container = document.getElementById('comments-container');
        container.innerHTML = '<p style="color: red;"> data tidak dapat dimuat naik.</p>';
    }
}

fetchComments();

function displayComments(comments) {
    const container = document.getElementById('comments-container');
    let htmlOutput = '';


    comments.slice(0, 4).forEach((item, index) => {
        htmlOutput += `
            <div style="margin-bottom: 20px; border-bottom: 1px solid #ccc; padding-bottom: 10px;">
                <h3>Komen ${index + 1}</h3>
                <p><strong>Nama:</strong> ${item.name}</p>
                <p><strong>Emel:</strong> ${item.email}</p>
                <p><strong>Komen:</strong> ${item.body}</p>
            </div>
        `;
    });

    container.innerHTML = htmlOutput;
}