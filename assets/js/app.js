// JavaScript functions for Timbangan Sawit v1

document.addEventListener('DOMContentLoaded', function() {
    // 1. Automatic Netto Calculation (Timbang Keluar)
    const brutoInput = document.getElementById('berat_bruto');
    const taraInput = document.getElementById('berat_tara');
    const nettoInput = document.getElementById('berat_netto');
    
    if (brutoInput && taraInput && nettoInput) {
        const calculateNetto = () => {
            const bruto = parseFloat(brutoInput.value) || 0;
            const tara = parseFloat(taraInput.value) || 0;
            const netto = bruto - tara;
            nettoInput.value = netto >= 0 ? netto.toFixed(2) : '0.00';
        };
        
        taraInput.addEventListener('input', calculateNetto);
        // Initial run
        calculateNetto();
    }

    // 2. Setup autocomplete/suggestions
    setupAutocomplete('supir_search', 'supir_id', 'api/get_supir.php');
    setupAutocomplete('kendaraan_search', 'kendaraan_id', 'api/get_kendaraan.php');
    setupAutocomplete('supplier_search', 'supplier_id', 'api/get_supplier.php');
});

/**
 * Autocomplete/Suggestions helper
 * @param {string} searchInputId 
 * @param {string} hiddenInputId 
 * @param {string} apiEndpoint 
 */
function setupAutocomplete(searchInputId, hiddenInputId, apiEndpoint) {
    const searchInput = document.getElementById(searchInputId);
    const hiddenInput = document.getElementById(hiddenInputId);
    if (!searchInput || !hiddenInput) return;

    // Create suggestion box container
    const wrapper = searchInput.parentElement;
    // ensure wrapper position is relative for absolute positioning of box
    wrapper.style.position = 'relative';
    
    const suggestionBox = document.createElement('div');
    suggestionBox.className = 'suggestion-box d-none';
    wrapper.appendChild(suggestionBox);

    let debounceTimer;

    searchInput.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        const query = searchInput.value.trim();
        
        if (query.length < 1) {
            suggestionBox.innerHTML = '';
            suggestionBox.classList.add('d-none');
            return;
        }

        debounceTimer = setTimeout(() => {
            fetch(`${apiEndpoint}?q=${encodeURIComponent(query)}`)
                .then(res => res.json())
                .then(data => {
                    suggestionBox.innerHTML = '';
                    if (data.length === 0) {
                        const noResult = document.createElement('div');
                        noResult.className = 'suggestion-item text-muted';
                        noResult.textContent = 'Tidak ditemukan hasil';
                        suggestionBox.appendChild(noResult);
                    } else {
                        data.forEach(item => {
                            const option = document.createElement('div');
                            option.className = 'suggestion-item';
                            
                            // Customize text display depending on fields
                            let displayText = item.nama || item.no_polisi || '';
                            if (item.no_polisi) {
                                displayText += ` (${item.jenis})`;
                            } else if (item.no_ktp) {
                                displayText += ` - KTP: ${item.no_ktp}`;
                            } else if (item.tipe) {
                                displayText += ` (${item.tipe.toUpperCase()})`;
                            }
                            
                            option.textContent = displayText;
                            option.addEventListener('click', function() {
                                searchInput.value = item.nama || item.no_polisi || '';
                                hiddenInput.value = item.id;
                                suggestionBox.innerHTML = '';
                                suggestionBox.classList.add('d-none');
                            });
                            suggestionBox.appendChild(option);
                        });
                    }
                    suggestionBox.classList.remove('d-none');
                })
                .catch(err => console.error('Error fetching suggestions:', err));
        }, 300);
    });

    // Close suggestions list on clicking outside
    document.addEventListener('click', function(e) {
        if (e.target !== searchInput && e.target !== suggestionBox) {
            suggestionBox.classList.add('d-none');
        }
    });
}
