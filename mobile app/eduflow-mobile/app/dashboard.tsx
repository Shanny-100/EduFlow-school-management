import { useLocalSearchParams, useRouter } from 'expo-router';
import { useMemo } from 'react';
import { Pressable, ScrollView, StyleSheet, Text, View } from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';

import { Avatar, Card, MetricCard, PageHeader, SectionTitle, colors } from '../src/components/ui';
import { getDashboardSummary, getRecentPayments, getStudents } from '../src/lib/database';
import { isRole, type DashboardParams } from '../src/types';

const actions = [
  { title: 'Add student', icon: '+', color: '#F0EEFF', tint: '#625BD6', route: '/students' },
  { title: 'Take attendance', icon: '✓', color: '#E5F7F3', tint: '#259B79', route: '/attendance' },
  { title: 'Record payment', icon: '$', color: '#FFF2E5', tint: '#D58B31', route: '/payments' },
  { title: 'View classes', icon: '▦', color: '#EAF1FF', tint: '#4F82D9', route: '/classes' },
] as const;

export default function DashboardScreen() {
  const params = useLocalSearchParams<DashboardParams>();
  const router = useRouter();
  const role = isRole(params.role) ? params.role : 'Administrator';
  const email = typeof params.email === 'string' ? params.email : 'admin@eduflow.edu';
  const firstName = email.includes('@') ? email.split('@')[0].split(/[._-]/)[0] : 'Alex';

  const summary = useMemo(() => getDashboardSummary(), []);
  const students = useMemo(() => getStudents(), []);
  const payments = useMemo(() => getRecentPayments(), []);

  const activity = [
    { icon: '✓', color: '#E8F7F1', tint: '#2C9B73', title: 'Attendance marked', detail: `Active students · ${students.filter((student) => student.status === 'Active').length} on roll`, time: '9:42 AM' },
    { icon: '$', color: '#F0EEFF', tint: '#655ED7', title: 'Payment received', detail: `Latest receipt · ${payments[0]?.receipt_no ?? 'N/A'}`, time: '9:18 AM' },
    { icon: '+', color: '#FFF4E7', tint: '#D58B31', title: 'Student overview', detail: `${summary.totalStudents} recorded learners in total`, time: 'Yesterday' },
  ];

  return (
    <SafeAreaView style={styles.safe} edges={['top']}>
      <ScrollView contentContainerStyle={styles.content} showsVerticalScrollIndicator={false}>
        <PageHeader greeting="GOOD MORNING" name={firstName} role={role} isUser />
        <View style={styles.notice}><View style={styles.noticeIcon}><Text style={styles.noticeIconText}>✦</Text></View><View style={styles.noticeBody}><Text style={styles.noticeTitle}>Term 2 is in full swing</Text><Text style={styles.noticeCopy}>Your school is looking great today.</Text></View><Text style={styles.chevron}>›</Text></View>
        <SectionTitle title="School overview" action="This month" />
        <View style={styles.metricRow}><MetricCard icon="♙" value={String(summary.totalStudents)} label="Students" change="Live from the database" tone="purple" /><MetricCard icon="▦" value={String(students.length)} label="Visible records" change="Across class data" tone="blue" /></View>
        <View style={styles.metricRow}><MetricCard icon="✓" value={`${Math.max(0, Math.min(100, (summary.activeStudents / Math.max(1, summary.totalStudents)) * 100)).toFixed(1)}%`} label="Active" change="Currently enrolled" tone="green" /><MetricCard icon="$" value={`$${(summary.totalCollected / 1000).toFixed(1)}k`} label="Collected" change={`${summary.outstandingInvoices} invoices open`} tone="amber" /></View>
        <SectionTitle title="Quick actions" action="See all" onAction={() => router.push('/students')} />
        <View style={styles.actionGrid}>{actions.map((action) => <Pressable key={action.title} onPress={() => router.push(action.route)} style={({ pressed }) => [styles.action, pressed && styles.pressed]}><View style={[styles.actionIcon, { backgroundColor: action.color }]}><Text style={[styles.actionIconText, { color: action.tint }]}>{action.icon}</Text></View><Text style={styles.actionText}>{action.title}</Text><Text style={styles.actionArrow}>↗</Text></Pressable>)}</View>
        <SectionTitle title="Today at a glance" action="Full report" onAction={() => router.push('/attendance')} />
        <Card style={styles.attendanceCard}><View style={styles.attendanceTop}><View><Text style={styles.smallLabel}>MONDAY, 26 OCTOBER</Text><Text style={styles.attendanceTitle}>Attendance today</Text></View><View style={styles.rateBadge}><Text style={styles.rateText}>94.8%</Text></View></View><View style={styles.progressTrack}><View style={styles.progressFill} /></View><View style={styles.attendanceStats}><Text style={styles.presentText}>1,183 present</Text><Text style={styles.absentText}>65 absent</Text></View></Card>
        <SectionTitle title="Recent activity" action="View all" onAction={() => router.push('/payments')} />
        <Card style={styles.activityCard}>{activity.map((item, index) => <View key={item.title} style={[styles.activityRow, index < activity.length - 1 && styles.activityBorder]}><View style={[styles.activityIcon, { backgroundColor: item.color }]}><Text style={[styles.activityIconText, { color: item.tint }]}>{item.icon}</Text></View><View style={styles.activityText}><Text style={styles.activityTitle}>{item.title}</Text><Text style={styles.activityDetail}>{item.detail}</Text></View><Text style={styles.activityTime}>{item.time}</Text></View>)}</Card>
        <View style={styles.footnote}><Text style={styles.footnoteText}>All systems are up to date</Text><View style={styles.footnoteDot} /></View>
      </ScrollView>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  safe: { flex: 1, backgroundColor: colors.background }, content: { paddingHorizontal: 20, paddingTop: 10, paddingBottom: 26 },
  notice: { backgroundColor: '#EEEDFF', borderRadius: 15, padding: 13, flexDirection: 'row', alignItems: 'center', marginTop: 22, marginBottom: 23, gap: 11 }, noticeIcon: { width: 34, height: 34, borderRadius: 11, backgroundColor: '#DAD8FF', alignItems: 'center', justifyContent: 'center' }, noticeIconText: { color: '#5B55D9', fontSize: 18 }, noticeBody: { flex: 1 }, noticeTitle: { color: '#36336E', fontSize: 12, fontWeight: '800' }, noticeCopy: { color: '#7673A2', fontSize: 10, marginTop: 3 }, chevron: { fontSize: 23, color: '#7C78BC' },
  metricRow: { flexDirection: 'row', gap: 11, marginBottom: 11 }, actionGrid: { flexDirection: 'row', flexWrap: 'wrap', gap: 10, marginBottom: 23 }, action: { width: '48.3%', minHeight: 65, backgroundColor: '#FFF', borderWidth: 1, borderColor: '#F0F1F5', borderRadius: 13, flexDirection: 'row', alignItems: 'center', paddingHorizontal: 11, gap: 8 }, actionIcon: { width: 33, height: 33, borderRadius: 10, alignItems: 'center', justifyContent: 'center' }, actionIconText: { fontSize: 16, fontWeight: '800' }, actionText: { flex: 1, color: '#34384F', fontSize: 10, fontWeight: '700' }, actionArrow: { color: '#ABB0BD', fontSize: 13 }, pressed: { opacity: 0.75 },
  attendanceCard: { marginTop: 1, marginBottom: 22 }, attendanceTop: { flexDirection: 'row', alignItems: 'center', justifyContent: 'space-between' }, smallLabel: { color: '#9AA0B0', fontSize: 8, fontWeight: '800', letterSpacing: 1 }, attendanceTitle: { color: '#292D47', fontSize: 13, fontWeight: '800', marginTop: 5 }, rateBadge: { backgroundColor: '#E8F7F1', paddingHorizontal: 10, paddingVertical: 6, borderRadius: 8 }, rateText: { color: '#288D68', fontSize: 11, fontWeight: '800' }, progressTrack: { height: 8, backgroundColor: '#F0F1F6', borderRadius: 5, marginTop: 17, overflow: 'hidden' }, progressFill: { width: '94.8%', height: 8, borderRadius: 5, backgroundColor: '#43B98B' }, attendanceStats: { flexDirection: 'row', justifyContent: 'space-between', marginTop: 9 }, presentText: { color: '#4F9279', fontSize: 9, fontWeight: '700' }, absentText: { color: '#949BAD', fontSize: 9, fontWeight: '600' }, activityCard: { paddingVertical: 2, marginBottom: 13 }, activityRow: { flexDirection: 'row', alignItems: 'center', paddingVertical: 13, gap: 10 }, activityBorder: { borderBottomWidth: 1, borderBottomColor: '#F0F1F5' }, activityIcon: { width: 34, height: 34, borderRadius: 11, justifyContent: 'center', alignItems: 'center' }, activityIconText: { fontSize: 15, fontWeight: '800' }, activityText: { flex: 1 }, activityTitle: { color: '#34384F', fontSize: 10, fontWeight: '800' }, activityDetail: { color: '#969CAD', fontSize: 9, marginTop: 4 }, activityTime: { color: '#A2A7B4', fontSize: 8 }, footnote: { alignSelf: 'center', flexDirection: 'row', gap: 6, alignItems: 'center', paddingVertical: 6 }, footnoteText: { color: '#A0A6B4', fontSize: 9 }, footnoteDot: { width: 5, height: 5, borderRadius: 3, backgroundColor: '#4FBA8D' },
});
