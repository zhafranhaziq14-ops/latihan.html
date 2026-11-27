async function fetchComments() {
    try {
        const response = await fetch('https://api.bnm.gov.my/public/exchange-rate');
        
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

    var jam = document.getElementById("jam");
    function kemasJam() {
        var d = new Date();
        var tarikh = String(d.getDate()).padStart(2, "0") + "/" +
                     String(d.getMonth() + 1).padStart(2, "0") + "/" + d.getFullYear();
        jam.textContent = tarikh + "  " + d.toLocaleTimeString("en-GB");
    }
    kemasJam();
    setInterval(kemasJam, 1000);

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