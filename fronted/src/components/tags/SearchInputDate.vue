<script setup>
import { computed, ref, watch } from 'vue';


const isOpen = ref(false)
const date = ref('')
function calendarOpenClose(){
	isOpen.value = !isOpen.value
}
//Tanlangan sana
const currentDate = ref(new Date())
const startDate = ref(null)
const endDate = ref(null)

// Oylar ro'yxati
const months = ref(
	['Yanvar', 'Fevral', 'Mart', 'Aprell', 
	 'May', 'Iyun', 'Iyul', 'Avgust', 
	 'Sentyabr', 'Oktyabr', 'Noyabr', 'Dekabr']
)

// Haftalar ro'yxati
const weekDays = ['Du', 'Se', 'Ch', 'Pa', 'Ju', 'Sh', 'Ya']


// Yillar ro'yxati
const years = computed(() => {
	const year = new Date().getFullYear()
	return Array.from({length: 31}, (_, i) => year-10+i)
})


// Tanlangan oyni olish va uni o'zgartirish 
const currentMonth = computed({
	get: () => currentDate.value.getMonth(),
	set: (val) => {
		const newDate = new Date(currentDate.value)
		newDate.setMonth(val)
		currentDate.value = newDate
	}
})

function nextMonth(){
	if(currentMonth.value == 11){
		currentMonth.value = 0
		currentYear.value++
	} else {
		currentMonth.value++
	}
}

function previousMonth(){
	if(currentMonth.value == 0){
		currentMonth.value = 11
		currentYear.value--
	} else {
		currentMonth.value--
	}
}

// Tanlangan yilni olish va uni o'zgartirish
const currentYear = computed({
	get: () => currentDate.value.getFullYear(),
	set: (val) => {
		const newDate = new Date(currentDate.value)
		newDate.setFullYear(val)
		currentDate.value = newDate
	}
})


// tanlangan yil-oydagi sanalar ro'yxati

const callendarDays = computed(() => {
	const year = currentYear.value
	const month = currentMonth.value
	const firstDay = new Date(year, month)
	const lastDay = new Date(year, month + 1, 0)

	const days = []

	let firstDayOfWeek = firstDay.getDay()

	if (firstDayOfWeek === 0) firstDayOfWeek = 7
	for (let i = 1; i < firstDayOfWeek; i++) {
		days.push({number: '', date: null})
	}

    for (let d = 1; d <= lastDay.getDate(); d++) {
        const date = new Date(year, month, d)
        days.push({
            number: d,
            date: date,
        })
    }
    
    return days
})

function printDay(day){
	if(!startDate.value || endDate.value){
		startDate.value = day
		endDate.value = null
	} else {
		endDate.value = day
        isOpen.value = false
	}
	if(startDate.value && endDate.value){
		if(endDate.value < startDate.value){
			[startDate.value, endDate.value] = [endDate.value, startDate.value]
            
        }

}}


function getStartEndClass(day) {
  const start = startDate.value
  const end = endDate.value
  

  const isStart = start && isSameDay(start, day)
  const isEnd = end && isSameDay(end, day)
  
  if (isStart && isEnd) {
    return 'start-day end-day'
  }
  if (isStart) {
    return 'start-day'
  }
  if (isEnd) {
    return 'end-day'
  }
  return ''
}

function isSameDay(date1, date2) {
  if (!date1 || !date2) return false
  return date1.toDateString() === date2.toDateString()
}

function isBetween(date, start, end) {
  if (!date || !start || !end) return false
  
  const time = date.getTime()
  const startTime = start.getTime()
  const endTime = end.getTime()
  
  return time > startTime && time < endTime
}



function clearDay(){
	startDate.value = null
	endDate.value = null
}

const emit = defineEmits(['update:modelValue'])

watch([() => startDate.value, () => endDate.value], ([newStartDate, newEndDate]) => {

	if(!newStartDate && !newEndDate){
        date.value = ''
		emit('update:modelValue', date.value)
	}
	if(newStartDate && newEndDate){

        let startYear = newStartDate.getFullYear()
        let stsrtMonth = (newStartDate.getMonth() +1).toString().padStart(2, '0')
        let startDay = (newStartDate.getDate()).toString().padStart(2, '0')

        const nextDay = new Date(newEndDate)
        nextDay.setDate(newEndDate.getDate() + 1)
        let endYear = nextDay.getFullYear()
        let endMonth = (nextDay.getMonth() +1).toString().padStart(2, '0')
        let endDay = (nextDay.getDate()).toString().padStart(2, '0')
        date.value = `${startYear}-${stsrtMonth}-${startDay}:${endYear}-${endMonth}-${endDay}`
		emit('update:modelValue', date.value)
	}
	
})

</script>

<template>
		<div class="row">
			<div class="col input-date-container">
				<!--Blok Input-->
				<div class="row p-0 m-0">
      				<div class="input-group shadow-sm p-0 ">
                        <span class="btn  rounded-0 border-0" 
                              style="background-color: #fff;">
                            <svg xmlns="http://www.w3.org/2000/svg" 
                                 width="14" 
                                 height="14" 
                                 fill="currentColor" 
                                 class="bi bi-search" 
                                 viewBox="0 0 16 16">
                                <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 
                                         1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
                            </svg>
                        </span>
						<input 
							@click="calendarOpenClose" 
							class="form-control rounded-0 border-0 fontsize12px" 
							type="text"
							placeholder="So’ngi faollikni qidirish"
                            readonly
                            :value="date">
					</div>
    			</div>
				<!--Blok calendar-->
				<div class="row border-0">
					<div v v-if="isOpen" class=" shadow-lg rounded pt-2 calendar"  >
						<!--Header calendar-->
          				<div class="d-flex justify-content-between pt-2">
							<!--Button previous-->
            				<div class="">
              					<button @click="previousMonth()" class="btn ps-0">
									<svg 
										xmlns="http://www.w3.org/2000/svg" 
										width="16" 
										height="16" 
										fill="currentColor" 
										class="bi bi-arrow-left" 
										viewBox="0 0 16 16"
										>
  										<path 
											fill-rule="evenodd" 
											d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 
									   		   0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8"/>
									</svg>
								</button>
            				</div>
							<!--Selects Months and Years-->
            				<div class="">
								<div class="row">
									<div class="col-6 p-0">
										<select class="form-select" v-model="currentMonth" >
                							<option 
												v-for="val, index in months" 
												:key="index" 
												:value="index"
												>
												{{val}}
											</option>     
                						</select>
									</div>
									<div class="col-6">
										<select class="form-select" v-model="currentYear">
                							<option 
												v-for="val, index in years" 
												:key="index" 
												:value="val"
												> 
												{{val}}
											</option>
                						</select>
									</div>
								</div>
							</div>
							<!--Button nextMonth-->
							<div class="">
              					<button @click="nextMonth()" class="btn pe-0">
									<svg 
										xmlns="http://www.w3.org/2000/svg" 
										width="16" 
										height="16" 
										fill="currentColor" 
										class="bi bi-arrow-right" 
										viewBox="0 0 16 16">
  										<path 
											fill-rule="evenodd" 
											d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 
									   		   0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8"/>
									</svg>
								</button>
							</div>
          				</div>
						<!--Body calendar-->
          				<div class="row pt-2">
							<!--Row week nname-->
							<div class="grid-7 text-center">
								<div v-for="value in weekDays">
									{{value}}
								</div>
							</div>
							<!-- Row days -->
							<div class="grid-7 pt-3">
								<div 
									v-for="value in callendarDays"
									class="text-center"
									:class="(isBetween(value.date, startDate, endDate))? 'days' : ''"
									style="width: 39px; height: 39px;">
									<div 
										v-if="value.number" 
										class="btn-day"
										:class="getStartEndClass(value.date)"
										@click="printDay(value.date)"
										style="align-items: center; display: flex; justify-content: center;"
										>
										{{value.number}}
									</div>
								</div>
							</div>
          				</div>
						<!-- Footer tugashi-->
          				<div class="d-flex justify-content-between pt-2 pb-2">
							<div class="">
						<button @click="clearDay" class="btn btn-outline-danger">
							Tozalash
						</button>
						
					</div>
					<div class="">
						<button @click="isOpen = false" class="btn-close">

						</button>
					</div>
					
          		</div>
      		</div>
		</div>
			</div>
		</div>
</template>

<style scoped>
.grid-7 {
    display: grid;
	align-items: center; 
    grid-template-columns: repeat(7, minmax(0, 1fr));
    gap: 1px;
}

.btn-day{
	border: none;
	width: 100%;
	height: 100%;
	cursor: pointer;
}

.btn-day:hover{
	background-color: rgb(245, 246, 248);
	border-radius: 10%;
}

.start-day{
	background-color: rgb(16, 156, 241);
	border-top-left-radius: 15%;
	border-bottom-left-radius: 10%;
}

.end-day{
	background-color: rgb(16, 156, 241);
	border-top-right-radius: 15%;
	border-bottom-right-radius: 10%;
}

.days{
	background-color: rgb(213, 224, 234);
}


.input-date-container {
  position: relative;  
  display: inline-block;
  width: 100%;
}


.calendar {
  position: absolute;  
  top: 100%;           
  right: 10%;
  z-index: 1000;      
  background: white;
  width: 100%;
  min-width: 310px;
}

input::placeholder {
    color: #90A0B7;
    font-size: 12px;
}
.form-control:focus {
    box-shadow: none;
}

.input-group:focus-within {
    border: 2px solid #86b7fe;
    box-shadow: 0 0 0 0.1rem rgb(143, 178, 227);
}
</style>
