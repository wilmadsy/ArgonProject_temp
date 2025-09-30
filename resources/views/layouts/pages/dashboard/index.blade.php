@extends('layouts.main')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendar App</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f0f0f0;
            color: #333;
        }
        .calendar {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            border: 1px solid #ddd;
            border-radius: 5px;
            overflow: hidden;
            background-color: #fff;
        }
        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            background-color: #f5f5f5;
            border-bottom: 1px solid #ddd;
        }
        .calendar-title {
            font-size: 1.5em;
            font-weight: bold;
        }
        .calendar-nav {
            display: flex;
            gap: 10px;
        }
        button {
            padding: 5px 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 3px;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background-color: #f2f2f2;
            padding: 10px;
            text-align: center;
        }
        td {
            border: 1px solid #ddd;
            padding: 10px;
            height: 80px;
            vertical-align: top;
        }
        .day-number {
            font-weight: bold;
            margin-bottom: 5px;
        }
        .event {
            font-size: 0.8em;
            background-color: #e3f2fd;
            padding: 2px 5px;
            border-radius: 3px;
            margin-bottom: 2px;
        }
        .today {
            background-color: #fffde7;
        }
        .other-month {
            color: #aaa;
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>
    <div class="calendar">
        <div class="calendar-header">
            <div class="calendar-title" id="month-year">December 2021</div>
            <div class="calendar-nav">
                <button id="prev-month">Previous</button>
                <button id="today">Today</button>
                <button id="next-month">Next</button>
            </div>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Sun</th>
                    <th>Mon</th>
                    <th>Tue</th>
                    <th>Wed</th>
                    <th>Thu</th>
                    <th>Fri</th>
                    <th>Sat</th>
                </tr>
            </thead>
            <tbody id="calendar-body">
                <!-- Calendar days will be generated here -->
            </tbody>
        </table>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let currentDate = new Date(2021, 11, 1); // December 2021
            const today = new Date();
            
            // Events data
            const events = {
                '2021-11-28': [''],
                '2021-11-29': [''],
                '2021-11-30': [''],
                '2021-12-01': [''],
                '2021-12-05': [''],
                '2021-12-06': [''],
                '2021-12-19': [''],
                '2021-12-20': ['']
            };

            // Initialize calendar
            renderCalendar(currentDate);

            // Navigation buttons
            document.getElementById('prev-month').addEventListener('click', function() {
                currentDate.setMonth(currentDate.getMonth() - 1);
                renderCalendar(currentDate);
            });

            document.getElementById('next-month').addEventListener('click', function() {
                currentDate.setMonth(currentDate.getMonth() + 1);
                renderCalendar(currentDate);
            });

            document.getElementById('today').addEventListener('click', function() {
                currentDate = new Date();
                renderCalendar(currentDate);
            });

            function renderCalendar(date) {
                const year = date.getFullYear();
                const month = date.getMonth();
                
                // Update month/year display
                document.getElementById('month-year').textContent = 
                    new Date(year, month, 1).toLocaleDateString('en-US', { 
                        month: 'long', 
                        year: 'numeric' 
                    });
                
                // Get first day of month and total days
                const firstDay = new Date(year, month, 1).getDay();
                const daysInMonth = new Date(year, month + 1, 0).getDate();
                const daysInPrevMonth = new Date(year, month, 0).getDate();
                
                let calendarBody = document.getElementById('calendar-body');
                calendarBody.innerHTML = '';
                
                let dateNum = 1;
                let nextMonthDate = 1;
                
                // Create calendar rows
                for (let i = 0; i < 6; i++) {
                    // Stop if we've rendered all days
                    if (dateNum > daysInMonth && i > 0) break;
                    
                    const row = document.createElement('tr');
                    
                    // Create cells for each day of week
                    for (let j = 0; j < 7; j++) {
                        const cell = document.createElement('td');
                        
                        if (i === 0 && j < firstDay) {
                            // Days from previous month
                            const prevMonthDay = daysInPrevMonth - firstDay + j + 1;
                            cell.innerHTML = `<div class="day-number other-month">${prevMonthDay}</div>`;
                        } else if (dateNum > daysInMonth) {
                            // Days from next month
                            cell.innerHTML = `<div class="day-number other-month">${nextMonthDate}</div>`;
                            nextMonthDate++;
                        } else {
                            // Current month days
                            const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(dateNum).padStart(2, '0')}`;
                            const isToday = today.getFullYear() === year && 
                                          today.getMonth() === month && 
                                          today.getDate() === dateNum;
                            
                            cell.innerHTML = `<div class="day-number">${dateNum}</div>`;
                            
                            // Add events if any
                            if (events[dateStr]) {
                                events[dateStr].forEach(event => {
                                    cell.innerHTML += `<div class="event">${event}</div>`;
                                });
                            }
                            
                            // Highlight today
                            if (isToday) {
                                cell.classList.add('today');
                            }
                            
                            dateNum++;
                        }
                        
                        row.appendChild(cell);
                    }
                    
                    calendarBody.appendChild(row);
                }
            }
        });
    </script>
</body>
</html>
@endsection

@section('content1')
<div class="flex flex-wrap -mx-3">
  <!-- card1 -->
  <div class="w-full max-w-full px-3 mb-6 sm:w-1/2 sm:flex-none xl:mb-0 xl:w-1/4">
    <div class="relative flex flex-col min-w-0 break-words bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl bg-clip-border">
      <div class="flex-auto p-4">
        <div class="flex flex-row -mx-3">
          <div class="flex-none w-2/3 max-w-full px-3">
            <div>
                @if (auth()->check())
                    <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">Total Kartu Keluarga</p>
                    <h5 class="mb-2 font-bold dark:text-white">{{ $countfc }}</h5>
                    <p class="mb-0 dark:text-white dark:opacity-60">
                        <span class="text-sm font-bold leading-normal text-red-600">NOW</span>        
                    </p> 
                @else
                    <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">Today's document</p>
                    <h5 class="mb-2 font-bold dark:text-white">3,462</h5>
                    <p class="mb-0 dark:text-white dark:opacity-60">
                        <span class="text-sm font-bold leading-normal text-red-600">-3%</span>
                        since last quarter
                    </p>    
                @endif
                
            </div>
          </div>
          <div class="px-3 text-right basis-1/3">
            <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl from-emerald-500 to-teal-400">
              <i class="ni leading-none ni-paper-diploma text-lg relative top-3.5 text-white"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- card2 -->
  <div class="w-full max-w-full px-3 mb-6 sm:w-1/2 sm:flex-none xl:mb-0 xl:w-1/4">
    <div class="relative flex flex-col min-w-0 break-words bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl bg-clip-border">
      <div class="flex-auto p-4">
        <div class="flex flex-row -mx-3">
          <div class="flex-none w-2/3 max-w-full px-3">
            <div>
            
            @if (auth()->check())
                @if (auth()->user()->role == 'admin')
                    <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">Total User</p>
                    <h5 class="mb-2 font-bold dark:text-white">{{ $count }}</h5> 
                    <p class="mb-0 dark:text-white dark:opacity-60">
                        <span class="text-sm font-bold leading-normal text-emerald-500">+3%</span>
                        since last week
                    </p>
                @else
                    <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">Today's User</p>
                    <h5 class="mb-2 font-bold dark:text-white">2,300</h5>
                    <p class="mb-0 dark:text-white dark:opacity-60">
                        <span class="text-sm font-bold leading-normal text-emerald-500">+3%</span>
                        since last week
                    </p>
                @endif
            @else
                    <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">Today's User</p>
                    <h5 class="mb-2 font-bold dark:text-white">2,300</h5>
                    <p class="mb-0 dark:text-white dark:opacity-60">
                        <span class="text-sm font-bold leading-normal text-emerald-500">+3%</span>
                        since last week
                    </p>
            @endif
            
            </div>
          </div>
          <div class="px-3 text-right basis-1/3">
            <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl from-red-600 to-orange-600">
              <i class="ni leading-none ni-world text-lg relative top-3.5 text-white"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- card3 -->
  <div class="w-full max-w-full px-3 mb-6 sm:w-1/2 sm:flex-none xl:mb-0 xl:w-1/4">
    <div class="relative flex flex-col min-w-0 break-words bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl bg-clip-border">
      <div class="flex-auto p-4">
        <div class="flex flex-row -mx-3">
          <div class="flex-none w-2/3 max-w-full px-3">
            <div>
              <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">Today's Money</p>
              <h5 class="mb-2 font-bold dark:text-white">$53,000</h5>
              <p class="mb-0 dark:text-white dark:opacity-60">
                <span class="text-sm font-bold leading-normal text-emerald-500">+55%</span>
                since yesterday
              </p>
            </div>
          </div>
          <div class="px-3 text-right basis-1/3">
            <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl from-blue-500 to-violet-500">
              <i class="ni leading-none ni-money-coins text-lg relative top-3.5 text-white"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- card4 -->
  <div class="w-full max-w-full px-3 sm:w-1/2 sm:flex-none xl:w-1/4">
    <div class="relative flex flex-col min-w-0 break-words bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl bg-clip-border">
      <div class="flex-auto p-4">
        <div class="flex flex-row -mx-3">
          <div class="flex-none w-2/3 max-w-full px-3">
            <div>
              <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">Sales</p>
              <h5 class="mb-2 font-bold dark:text-white">$103,430</h5>
              <p class="mb-0 dark:text-white dark:opacity-60">
                <span class="text-sm font-bold leading-normal text-emerald-500">+5%</span>
                than last month
              </p>
            </div>
          </div>
          <div class="px-3 text-right basis-1/3">
            <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl from-orange-500 to-yellow-500">
              <i class="ni leading-none ni-cart text-lg relative top-3.5 text-white"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection                           