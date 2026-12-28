import { mountChart, readConfig } from '../helpers';

export default (el) => {
    const { data } = readConfig(el);

    mountChart(el, (dark) => ({
        series: [data],
        colors: ['#F04438'],
        chart: {
            fontFamily: "'Google Sans Flex', sans-serif",
            type: 'radialBar',
            height: 280,
            toolbar: { show: false },
        },
        plotOptions: {
            radialBar: {
                hollow: { size: '68%', margin: 0 },
                track: {
                    background: dark ? '#2A3348' : '#EAECF0',
                },
                dataLabels: {
                    name: { show: false },
                    value: {
                        show: true,
                        fontSize: '26px',
                        fontFamily: "'Google Sans Flex', sans-serif",
                        fontWeight: 600,
                        color: dark ? '#F2F4F7' : '#101828',
                        offsetY: 6,
                        formatter: (val) => `${val}%`,
                    },
                },
            },
        },
        stroke: { lineCap: 'round' },
        labels: ['Mutu'],
    }));
};
