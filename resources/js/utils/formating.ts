export const formatDateAndTime = (dateString: string): string => {
    if (!dateString) return 'N/A';
    try {
        const date = new Date(dateString);
        const options: Intl.DateTimeFormatOptions = {
            year: 'numeric', month: '2-digit', day: '2-digit',
            hour: '2-digit', minute: '2-digit', second: '2-digit',
            hour12: false, timeZone: 'Europe/Berlin'
        };
        return date.toLocaleString('de-DE', options);
    } catch (e) {
        console.error("Error formatting date:", e);
        return dateString;
    }
};

export const formatDate = (dateString: string): string => {
    if (!dateString) return 'N/A';
    try {
        const date = new Date(dateString);
        return date.toLocaleDateString('de-DE', {
            year: 'numeric',
            month: '2-digit',
            day: '2-digit',
        });

    } catch (e) {
        console.error("Error formatting date:", e);
        return dateString;
    }
};
