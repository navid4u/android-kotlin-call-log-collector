package com.callsync.app
import org.junit.Assert.*
import org.junit.Test
class JalaliCalendarTest{
 @Test fun nowruzKnownDates(){assertEquals(CalendarDate(2026,3,21),JalaliCalendar.toGregorian(1405,1,1));assertEquals(CalendarDate(1405,1,1),JalaliCalendar.fromGregorian(2026,3,21))}
 @Test fun roundTrip(){for(y in 1390..1410)for(m in 1..12){val d=JalaliCalendar.monthLength(y,m);val g=JalaliCalendar.toGregorian(y,m,d);assertEquals(CalendarDate(y,m,d),JalaliCalendar.fromGregorian(g.year,g.month,g.day))}}
 @Test fun invalidDates(){assertFalse(JalaliCalendar.isValid(1404,12,30));assertFails{JalaliCalendar.parse("1404/13/01")}}
 private fun assertFails(block:()->Unit){try{block();fail("Expected failure")}catch(_:IllegalArgumentException){}}
}
