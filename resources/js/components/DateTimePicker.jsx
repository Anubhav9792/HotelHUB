import React, { useState } from 'react';
import DatePicker from 'react-datepicker';
import "react-datepicker/dist/react-datepicker.css";

function DateTimePicker({ inputId }) {
    const [selectedDate, setSelectedDate] = useState(null);

    const handleChange = (date) => {
        setSelectedDate(date);
        const input = document.getElementById(inputId);
        if (input) input.value = date?.toISOString() || '';
    };

    return (
        <DatePicker
            selected={selectedDate}
            onChange={handleChange}
            showTimeSelect
            dateFormat="Pp"
        />
    );
}

export default DateTimePicker;
