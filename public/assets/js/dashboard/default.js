// //dashboard default page in chart-1
// var options = {
//   series: [{
//       data: [
//           [1327359600000, 65.95],
//           [1327446000000, 65.34],
//           [1327532400000, 65.18],
//           [1327618800000, 65.05],
//           [1327878000000, 65.00],
//           [1327964400000, 63.95],
//           [1328050800000, 62.24],
//           [1328137200000, 63.29],
//           [1328223600000, 65.85],
//           [1328482800000, 60.86],
//           [1328569200000, 62.28],
//           [1328655600000, 59.10],
//           [1328742000000, 59.65],
//           [1328828400000, 59.21],
//           [1329087600000, 60.35],
//           [1329174000000, 60.44]
//       ]
//   }],
//   chart: {
//       id: 'area-datetime',
//       type: 'area',
//       height: 425,
//       zoom: {
//           autoScaleYaxis: true
//       },
//       toolbar: {
//           show: false
//       },
//   },
//   annotations: {
//       yaxis: [{
//           y: 50,
//           borderColor: vihoAdminConfig.primary,
//           label: {
//               show: true,
//               text: 'Support',
//               style: {
//                   color: "#fff",
//                   background: vihoAdminConfig.primary
//               }
//           }
//       }],
//       xaxis: [{
//           x: new Date('15 Nov 2012').getTime(),
//           borderColor: vihoAdminConfig.primary,
//           yAxisIndex: 50,
//           label: {
//               show: false,
//               text: '$859,432',
//               style: {
//                   color: "#fff",
//                   background: vihoAdminConfig.primary
//               }
//           },
//       }]
//   },
//   dataLabels: {
//       enabled: false
//   },
//   markers: {
//       size: 0,
//       style: 'hollow',
//   },
//   xaxis: {
//       type: 'datetime',
//       min: new Date('01 Apr 2012').getTime(),
//       tickAmount: 6,
//       axisTicks: {
//           show: false,
//       },
//       axisBorder: {
//           show: false
//       },
//   },
//   tooltip: {
//       x: {
//           format: 'dd MMM yyyy'
//       },
//   },
//   fill: {
//       type: 'gradient',
//       gradient: {
//           shadeIntensity: 1,
//           opacityFrom: 0.7,
//           opacityTo: 0.9,
//           stops: [0, 100]
//       }
//   },
//   responsive: [{
//       breakpoint: 1366,
//       options: {
//           chart: {
//               height: 350
//           }
//       }
//   },
//    {
//       breakpoint: 1238,
//       options: {
//           chart: {
//               height:300
//           },
//           grid: {
//             padding: {
//               bottom: 5,
//            },
//           }
//       }
//   },
//   {
//     breakpoint: 992,
//     options: {
//         chart: {
//             height: 300
//         }
//     }
// },
// {
//       breakpoint: 551,
//       options: {
//           grid: {
//             padding: {
//               bottom:10,
//            },
//           }
//       }
//   },
//   {
//     breakpoint: 535,
//     options: {
//         chart: {
//             height: 250
//         }

//     }
// }],

//   colors: [vihoAdminConfig.primary],
// };
// var charttimeline = new ApexCharts(document.querySelector("#chart-timeline-dashbord"), options);
// charttimeline.render();

// var series_data =[0,0,0];
// console.log(1, series_data)
// var req = new XMLHttpRequest();
// req.responseType = 'json';
// req.open('POST', 'http://localhost/pms/api/json', true);
// req.onload  = function() {
//    series_data = req.response;
//    console.log(2, series_data)


// var options17 = {
//     series: series_data,
//     chart: {
//         height: 380,
//         type: 'radialBar',
//     },
//     plotOptions: {
//         radialBar: {
//             offsetY: 0,
//             startAngle: 0,
//             endAngle: 270,
//             hollow: {
//                 margin: 5,
//                 size: '30%',
//                 background: 'transparent',
//                 image: undefined,
//             },
//             dataLabels: {
//                 name: {
//                     show: false,
//                 },
//                 value: {
//                     show: false,
//                 }
//             }
//         }
//     },
//     colors: [vihoAdminConfig.primary, vihoAdminConfig.secondary, vihoAdminConfig.primary, vihoAdminConfig.secondary],
//     labels: ['All Contracts', 'Active Contracts', 'Inactive Contracts'],
//     legend: {
//         show: true,
//         floating: true,
//         fontSize: '14px',
//         position: 'left',
//         fontFamily: 'Roboto',
//         fontweight: 400,
//         // offsetX:30,
//         offsetY: 30,
//         labels: {
//             useSeriesColors: true,
//         },
//         markers: {
//             size: 0,
//             show: false,
//         },
//         formatter: function(seriesName, opts) {
//             return seriesName + ":  " + opts.w.globals.series[opts.seriesIndex]
//         },
//         itemMargin: {
//             vertical: 5,
//             horizontal: 2
//         }
//     },
//     stroke: {
//         lineCap: 'round'
//     },
//     responsive: [{
//         breakpoint: 480,
//         options: {
//             legend: {
//                 show: true,
//                 fontSize: '10px',
//             }
//         }
//     }]
//   };
//   var chart17 = new ApexCharts(document.querySelector("#chart-dashbord"), options17);
//   chart17.render();
// };
// req.send(null);

// console.log(3, series_data)
// // second chart dashbord dafault
// // chart-4 dashbord
// var options21 = {
//   series: [{
//       name: 'series1',
//       data: [90, 78, 90, 84, 94, 60, 95, 88, 95]
//   }],
//   chart: {
//       height: 405,
//       type: 'area',
//       toolbar: {
//           show: false
//       }
//   },
//   dataLabels: {
//       enabled: false
//   },
//   stroke: {
//       curve: 'smooth'
//   },
//   xaxis: {
//       type: 'datetime',
//       enabled: false,
//       categories: ["2018-09-19T00:00:00.000Z", "2018-09-19T01:30:00.000Z", "2018-09-19T02:30:00.000Z", "2018-09-19T03:30:00.000Z", "2018-09-19T04:30:00.000Z", "2018-09-19T05:30:00.000Z", "2018-09-19T06:30:00.000Z"]
//   },
//   yaxis: {
//       show: false,
//   },
//   xaxis: {
//       show: false,
//       labels: {
//           show: false,
//       },
//       axisTicks: {
//           show: false,
//       },
//   },
//   tooltip: {
//       x: {
//           format: 'dd/MM/yy HH:mm',
//           enabled: false,
//       },
//   },
//   colors: [vihoAdminConfig.secondary],
//   responsive: [
//     {
//       breakpoint:1365,
//       options: {
//           chart: {
//               height: 220
//           }
//       },
//   },
//     {
//       breakpoint: 575,
//       options: {
//           chart: {
//               height: 180
//           }
//       },
//   },
//    {
//       breakpoint: 992,
//       options: {
//           chart: {
//               height: 250
//           }
//       },
//   }],
// };
// var chart21 = new ApexCharts(document.querySelector("#chart-3dash"), options21);
// chart21.render();


// //column chart
// var options54 = {
//   series: [{
//       data: [400, 230, 448, 370, 540, 580, 690, 1100, 1200]
//   }],
//   chart: {
//       type: "bar",
//       height: 200,
//       toolbar: {
//           show: false,
//       },
//   },
//   plotOptions: {
//       bar: {
//           horizontal: false,
//           distributed: true,
//           columnWidth: '30%',
//           startingShape: "rounded",
//           endingShape: "rounded",
//           colors: {
//               backgroundBarColors: ["#e5edef"],
//               backgroundBarOpacity: 1,
//               backgroundBarRadius: 9
//           }
//       }
//   },
//   dataLabels: {
//       enabled: false
//   },
//   grid: {
//       yaxis: {
//           lines: {
//               show: false
//           },
//       }
//   },
//   yaxis: {
//       labels: {
//           formatter: function(val) {
//               return val / 100 + "K";
//           },
//       },
//       labels: {
//           show: false,
//       },
//   },
//   xaxis: {
//       axisBorder: {
//           show: false
//       },
//       categories: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Sep", "Oct"],
//       labels: {
//           show: true,
//       },
//       axisTicks: {
//           show: false,
//       },
//   },
//   colors: [
//       vihoAdminConfig.primary,
//       vihoAdminConfig.primary,
//       vihoAdminConfig.primary,
//       vihoAdminConfig.primary,
//       vihoAdminConfig.primary,
//       vihoAdminConfig.primary,
//       vihoAdminConfig.primary,
//       vihoAdminConfig.primary,
//       vihoAdminConfig.primary
//   ],
//   legend: {
//       show: false
//   }
// };
// var chart54 = new ApexCharts(document.querySelector("#chart-unique-2"), options54);
// chart54.render();
// //new column charts
// var options55 = {
//   series: [{
//       name: "Properties",
//       data: [{
//           x: "Jan",
//           y: 20
//       }, {
//           x: "Feb",
//           y: 30
//       }, {
//           x: "Mar",
//           y: 56
//       }, {
//           x: "Apr",
//           y: 51,
//           fillColor: vihoAdminConfig.secondary,
//       }, {
//           x: "May",
//           y: 13
//       }, {
//           x: "Jun",
//           y: 29
//       }, {
//           x: "Jul",
//           y: 89
//       }, {
//           x: "Sep",
//           y: 73,
//           fillColor: vihoAdminConfig.secondary,
//       }, {
//           x: "Oct",
//           y: 32
//       }]
//   }],
//   chart: {
//       height: 300,
//       type: "bar",
//       toolbar: {
//           show: false,
//       },
//   },
//   plotOptions: {
//       bar: {
//           horizontal: false,
//           columnWidth: "30%",
//           startingShape: "rounded",
//           endingShape: "rounded",
//           colors: {
//               backgroundBarColors: ["#e5edef"],
//               backgroundBarOpacity: 1,
//               backgroundBarRadius: 9
//           }
//       },
//   },
//   stroke: {
//       show: false,
//   },
//   dataLabels: {
//       enabled: false
//   },
//   fill: {
//       opacity: 1
//   },
//   xaxis: {
//       // type: "datetime",
//       axisBorder: {
//           show: false
//       },
//       labels: {
//           show: true,
//       },
//       axisTicks: {
//           show: false,
//       },
//   },
//   yaxis: {
//       labels: {
//           show: false,
//       }
//   },
//   colors: [vihoAdminConfig.primary]
// };
// var chart55 = new ApexCharts(document.querySelector("#user-activation-dash-2"), options55);
// chart55.render();
