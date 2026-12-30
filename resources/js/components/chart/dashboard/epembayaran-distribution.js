import { mountChart, readConfig } from '../helpers';

/** Bar terdistribusi per jenis pembayaran (warna seri mengikuti palet brand). */
export default (el) => {
    const { categories, data, seriesName } = readConfig(el);
    const colors = ['#EA6267', '#2E90FA', '#12B76A', '#F79009', '#98A2B3'];

    mountChart(el, (dark) => ({
        series: [{ name: seriesName, data }],
        colors,
        chart: {
            fontFamily: "'Google Sans Flex', sans-serif",
            type: 'bar',
            height: 280,
            toolbar: { show: false },
        },
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: '48%',
                distributed: true,
                borderRadius: 6,
                borderRadiusApplication: 'end',
                dataLabels: { position: 'top' },
            },
        },
        dataLabels: {
            enabled: true,
            offsetY: -22,
            style: {
                fontSize: '12px',
                fontFamily: "'Google Sans Flex', sans-serif",
                fontWeight: 500,
                colors: [dark ? '#EA6267' : '#344054'],
            },
            dropShadow: { enabled: false },
        },
        legend: {
            show: true,
            position: 'bottom',
            horizontalAlign: 'center',
            fontFamily: "'Google Sans Flex', sans-serif",
            labels: { colors: dark ? '#98A2B3' : '#475467' },
            markers: { size: 8, strokeWidth: 0, radius: 2, offsetX: -2 },
            itemMargin: { horizontal: 4, vertical: 0 },
        },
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
            },
        },
        yaxis: {
            min: 0,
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
