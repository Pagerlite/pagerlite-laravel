import dayGridPlugin from '@fullcalendar/daygrid';
import { memberColor } from './members.js';

export const formatShiftDay = (value) =>
  new Date(value).toLocaleDateString(undefined, { weekday: 'short', month: 'short', day: 'numeric', timeZone: 'UTC' });

// "Mon, Aug 17 → Sun, Aug 23". Shifts end at midnight of the next day, so
// the last on-call day is the day before ends_at.
export const shiftRange = (shift) => {
  const start = formatShiftDay(shift.starts_at);
  const last = formatShiftDay(new Date(new Date(shift.ends_at).getTime() - 864e5));

  return start === last ? start : `${start} → ${last}`;
};

export const utcTodayStart = () => {
  const today = new Date();
  today.setUTCHours(0, 0, 0, 0);

  return today;
};

// The whole schedule runs on UTC days: every member sees the same day
// boundaries, and they match exactly what the server stores and validates.
export const calendarDefaults = (shifts) => ({
  plugins: [dayGridPlugin],
  timeZone: 'UTC',
  // A rolling four-week grid: the first row is always the current week, so
  // today sits at the top instead of buried mid-month.
  initialView: 'dayGridRolling',
  views: {
    dayGridRolling: {
      type: 'dayGrid',
      duration: { weeks: 4 },
    },
  },
  height: 900,
  firstDay: 1,
  dayCellClassNames: (arg) => (arg.date < utcTodayStart() ? ['bg-gray-50', 'cursor-not-allowed'] : []),
  events: shifts.map((shift) => ({
    id: shift.id,
    title: shift.member?.name ?? '',
    start: shift.starts_at,
    end: shift.ends_at,
    allDay: true,
    backgroundColor: memberColor(shift.member_id),
  })),
});
