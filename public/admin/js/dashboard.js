function toggleSidebar(){
    document.getElementById('sidebar').classList.toggle('open');
}

// VISITOR ANALYTICS CHART

const ctx = document.getElementById('visitorChart');

const weekLabels = [
    'Mon','Tue','Wed','Thu','Fri','Sat','Sun'
];

const weekData = [
    420,680,540,850,720,1050,910
];

const monthLabels = Array.from(
    {length:30},
    (_,i)=>'Day '+(i+1)
);

const monthData = [
    320,410,380,520,490,650,580,710,620,800,
    740,680,850,920,790,880,960,820,1050,940,
    1100,980,890,1150,1020,1200,1080,1250,1180,1350
];

const gradient = ctx.getContext('2d').createLinearGradient(0,0,0,260);

gradient.addColorStop(0,'rgba(139,112,255,.32)');
gradient.addColorStop(1,'rgba(139,112,255,0)');

const visitorChart = new Chart(ctx,{

    type:'line',

    data:{
        labels:weekLabels,

        datasets:[{
            label:'Visitors',
            data:weekData,
            borderColor:'#9275ff',
            backgroundColor:gradient,
            fill:true,
            tension:.4,
            borderWidth:3,
            pointRadius:3,
            pointBackgroundColor:'#fff',
            pointBorderColor:'#9275ff'
        }]
    },

    options:{
        responsive:true,
        maintainAspectRatio:false,

        plugins:{
            legend:{display:false}
        },

        scales:{
            x:{
                grid:{display:false},
                ticks:{
                    color:'#8996b2',
                    font:{size:10}
                }
            },

            y:{
                beginAtZero:true,
                grid:{
                    color:'rgba(255,255,255,.05)'
                },
                ticks:{
                    color:'#8996b2',
                    font:{size:10}
                }
            }
        }
    }

});

// CHART PERIOD CHANGE

document.getElementById('chartPeriod').addEventListener('change',function(){

    const isMonth = this.value === 'month';

    visitorChart.data.labels = isMonth ? monthLabels : weekLabels;

    visitorChart.data.datasets[0].data = isMonth ? monthData : weekData;

    visitorChart.update();

});


/* =================================
   PAGES DROPDOWN TOGGLE
================================= */

function togglePagesMenu() {

    const submenu = document.getElementById('pagesSubmenu');
    const toggle = document.getElementById('pagesToggle');

    if (!submenu || !toggle) {
        console.error('Pages dropdown elements not found');
        return;
    }

    submenu.classList.toggle('show');
    toggle.classList.toggle('open');
}
