import { mountChart, readConfig, areaTooltip } from '../helpers';

export default (el) => {
    const { categories, data, seriesName } = readConfig(el);
    const color = '#EA6267';

    mountChart(el, (dark) => ({
        series: [{ name: seriesName, data }],
        colors: [color],
        chart: {
            fontFamily: "'Google Sans Flex', sans-serif",
            type: 'area',
            height: 280,
            toolbar: { show: false },
            zoom: { enabled: false },
        },
        stroke: { curve: 'smooth', width: 2 },
        markers: {
            size: 4,
            colors: ['#FFFFFF'],
            strokeColors: [color],
            strokeWidth: 2,
            hover: { size: 6 },
        },
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.35,
                opacityTo: 0.02,
                stops: [0, 100],
                colorStops: [
                    { offset: 0, color, opacity: 0.35 },
                    { offset: 100, color, opacity: 0.02 },
                ],
            },
        },
        dataLabels: { enabled: false },
        legend: {
            show: true,
            position: 'bottom',
            horizontalAlign: 'center',
            fontFamily: "'Google Sans Flex', sans-serif",
            labels: { colors: dark ? '#98A2B3' : '#475467' },
            markers: { size: 8, strokeWidth: 0, radius: 2, offsetX: -2 },
            itemMargin: { horizontal: 4, vertical: 0 },
        },
        tooltip: { custom: areaTooltip, theme: dark ? 'dark' : 'light' },
        xaxis: {
            categories,
            axisBorder: { show: false },
            axisTicks: { show: false },
            labels: {
                style: {
                    colors: dark ? '#98A2B3' : '#667085',
                    fontFamily: "'Google Sans Flex', sans-serif",
                    fontSize: '12px',
                },
            },
        },
        yaxis: {
            min: 0,
            labels: {
                formatter: (val) => `Rp ${Math.round(val).toLocaleString('id-ID')}`,
                style: {
                    colors: dark ? '#98A2B3' : '#667085',
                    fontFamily: "'Google Sans Flex', sans-serif",
                    fontSize: '12px',
                },
            },
        },
        grid: {
            borderColor: dark ? '#1E2640' : '#EAECF0',
            strokeDashArray: 4,
            xaxis: { lines: { show: false } },
            yaxis: { lines: { show: true } },
            padding: { left: 0, right: 6 },
        },
    }));
};
