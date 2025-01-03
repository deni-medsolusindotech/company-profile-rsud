<div>
    <div id="calendar{{ $input }}" class="relative ">
        <div class="flex items-center justify-between mb-4">
            <button id="prevMonth{{ $input }}" class="bg-gray-300 hover:bg-gray-400 text-gray-700 font-bold py-2 px-4 rounded-l">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </button>
            <div id="monthYear1{{ $input }}" class="text-lg font-medium text-gray-900">Jun 2024</div>
            <button id="nextMonth{{ $input }}" class="bg-gray-300 hover:bg-gray-400 text-gray-700 font-bold py-2 px-4 rounded-r">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </button>
        </div>
        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="grid grid-cols-7 gap-2 text-center">
                <div class="text-sm text-gray-600">Sun</div>
                <div class="text-sm text-gray-600">Mon</div>
                <div class="text-sm text-gray-600">Tue</div>
                <div class="text-sm text-gray-600">Wed</div>
                <div class="text-sm text-gray-600">Thu</div>
                <div class="text-sm text-gray-600">Fri</div>
                <div class="text-sm text-gray-600">Sat</div>
            </div>
            <div id="calendar1{{ $input }}" class="grid grid-cols-7 gap-2 mt-4 text-center"></div>
        </div>
    </div>
</div>
@push('script')
<script>
    function date{{ $input }} () {
        // const selectDateButton = document.getElementById('selectDate');
        const calendar1 = document.getElementById('calendar1{{ $input }}');
        const monthYear1 = document.getElementById('monthYear1{{ $input }}');
        const prevMonthButton = document.getElementById('prevMonth{{ $input }}');
        const nextMonthButton = document.getElementById('nextMonth{{ $input }}');

        let currentDate = new Date();
        let selectedDate = null;

        const renderCalendar = (calendarElement, date, monthYearElement) => {
            calendarElement.innerHTML = '';
            const year = date.getFullYear();
            const month = date.getMonth();
            const firstDay = new Date(year, month, 1).getDay();
            const lastDate = new Date(year, month + 1, 0).getDate();

            const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
            monthYearElement.innerText = `${monthNames[month]} ${year}`;

            for (let i = 0; i < firstDay; i++) {
                calendarElement.innerHTML += `<div class="text-sm text-gray-600 "></div>`;
            }

            for (let i = 1; i <= lastDate; i++) {
                const dayElement = document.createElement('div');
                dayElement.innerText = i;
                dayElement.classList.add('text-sm', 'text-gray-600', 'cursor-pointer','p-2','bg-green-400','text-white','border');
                dayElement.addEventListener('click', () => {
                    selectedDate = new Date(year, month, i);
                    selectedDate2 = selectedDate.toDateString()
                    let input = "{{ $input }}"; 
                    $("#{{ $input }}").val(selectedDate.toDateString())
                    @this.dispatch('value', { selectedDate2,input })
                });
                calendarElement.appendChild(dayElement);
            }
        };

        prevMonthButton.addEventListener('click', () => {
            currentDate.setMonth(currentDate.getMonth() - 1);
            renderCalendar(calendar1, currentDate, monthYear1);
        });

        nextMonthButton.addEventListener('click', () => {
            currentDate.setMonth(currentDate.getMonth() + 1);
            renderCalendar(calendar1, currentDate, monthYear1);
        });

        renderCalendar(calendar1, currentDate, monthYear1);
    }
</script>
@endpush