import { mountChart, readConfig } from '../helpers';

export default (el) => {
    const { categories, data } = readConfig(el);
    const colors = ['#F04438', '#F79009', '#12B76A'];

    mountChart(el, (dark) => ({
        series: [{ name: 'Auditee', data }],
        colors,
        chart: {
            fontFamily: "'Google Sans Flex', sans-serif",
            type: 'bar',
            height: 260,
            toolbar: { show: false },
        },
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: '42%',
                distributed: true,
                borderRadius: 6,
                borderRadiusApplication: 'end',
            },
        },
        dataLabels: { enabled: false },
        legend: { show: false },
        stroke: { show: false },
        tooltip: {
            theme: dark ? 'dark' : 'light',
            y: { formatter: (val) => val },
        },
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
                title: {
                    text: '',
                },
            },
        },
        yaxis: {
            min: 0,
            max: 4,
            tickAmount: 4,
            labels: {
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
