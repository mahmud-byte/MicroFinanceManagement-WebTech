const loanSearch = document.getElementById("loanSearch");
const loanRows = document.getElementById("loanRows");
const loanSearchMessage = document.getElementById("loanSearchMessage");
let loanSearchTimer;

if (loanSearch && loanRows && loanSearchMessage) {
    loanSearch.addEventListener("input", function() {
        clearTimeout(loanSearchTimer);
        loanSearchTimer = setTimeout(searchLoans, 250);
    });
}

async function searchLoans() {
    const query = loanSearch.value.trim();
    const url = new URL(loanSearch.dataset.searchUrl, window.location.href);
    url.searchParams.set("q", query);
    loanSearchMessage.textContent = "Searching...";

    try {
        const response = await fetch(url, {
            headers: { "Accept": "application/json" }
        });
        const result = await response.json();
        if (!response.ok) {
            throw new Error(result.error || "Search failed.");
        }

        const matchingIds = new Set(
            result.applications.map(function(application) {
                return String(application.id);
            })
        );
        let visibleCount = 0;
        loanRows.querySelectorAll("tr[data-loan-id]").forEach(function(row) {
            row.hidden = !matchingIds.has(row.dataset.loanId);
            if (!row.hidden) {
                visibleCount += 1;
            }
        });

        const emptyRow = document.getElementById("emptyLoansRow");
        if (emptyRow) {
            emptyRow.hidden = query !== "";
        }
        loanSearchMessage.textContent = visibleCount === 0 && query !== ""
            ? "No matching applications."
            : "";
    } catch (error) {
        loanSearchMessage.textContent = error.message || "Search is unavailable.";
    }
}
