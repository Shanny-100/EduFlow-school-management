import type { ReactNode } from 'react';
import { Pressable, StyleSheet, Text, View, type StyleProp, type ViewStyle } from 'react-native';

export const colors = {
  background: '#F6F7FB', ink: '#252943', muted: '#858C9F', purple: '#5B55D9', border: '#EEF0F5',
};

export function Card({ children, style }: { children: ReactNode; style?: StyleProp<ViewStyle> }) {
  return <View style={[styles.card, style]}>{children}</View>;
}

export function PageHeader({ greeting, name, role, isUser }: { greeting: string; name: string; role?: string; isUser?: boolean }) {
  return (
    <View style={styles.header}>
      <View style={styles.headerCopy}>
        <Text style={styles.greeting}>{greeting}</Text>
        <Text style={styles.name}>{isUser ? 'Hi, ' : ''}{name}<Text style={styles.wave}> ✦</Text></Text>
        {role ? <Text style={styles.role}>{role} · Greenfield Academy</Text> : null}
      </View>
      <Pressable accessibilityRole="button" accessibilityLabel="Notifications" style={styles.bell}>
        <Text style={styles.bellIcon}>♧</Text><View style={styles.bellDot} />
      </Pressable>
    </View>
  );
}

export function SectionTitle({ title, action, onAction }: { title: string; action?: string; onAction?: () => void }) {
  return <View style={styles.sectionTitleRow}><Text style={styles.sectionTitle}>{title}</Text>{action ? <Pressable onPress={onAction} accessibilityRole="button"><Text style={styles.sectionAction}>{action} <Text style={styles.sectionArrow}>›</Text></Text></Pressable> : null}</View>;
}

export function MetricCard({ icon, value, label, change, tone }: { icon: string; value: string; label: string; change: string; tone: 'purple' | 'blue' | 'green' | 'amber' }) {
  return (
    <View style={styles.metricCard}>
      <View style={styles.metricTop}><View style={[styles.metricIcon, toneStyles[tone]]}><Text style={[styles.metricGlyph, toneTextStyles[tone]]}>{icon}</Text></View><Text style={styles.metricMore}>···</Text></View>
      <Text style={styles.metricValue}>{value}</Text><Text style={styles.metricLabel}>{label}</Text><Text style={styles.metricChange}>{change}</Text>
    </View>
  );
}

export function Avatar({ initials, color = '#ECEBFF', textColor = '#5B55D9', size = 40 }: { initials: string; color?: string; textColor?: string; size?: number }) {
  return <View style={[styles.avatar, { backgroundColor: color, width: size, height: size, borderRadius: size / 3 }]}><Text style={[styles.avatarText, { color: textColor, fontSize: size * 0.31 }]}>{initials}</Text></View>;
}

export function EmptyState({ title, detail }: { title: string; detail: string }) {
  return <Card style={styles.empty}><View style={styles.emptyIcon}><Text style={styles.emptyGlyph}>✦</Text></View><Text style={styles.emptyTitle}>{title}</Text><Text style={styles.emptyDetail}>{detail}</Text></Card>;
}

const toneStyles = StyleSheet.create({ purple: { backgroundColor: '#F0EEFF' }, blue: { backgroundColor: '#EAF1FF' }, green: { backgroundColor: '#E7F7F0' }, amber: { backgroundColor: '#FFF3E6' } });
const toneTextStyles = StyleSheet.create({ purple: { color: '#655ED7' }, blue: { color: '#4B7FD4' }, green: { color: '#299872' }, amber: { color: '#D59037' } });
const styles = StyleSheet.create({
  card: { backgroundColor: '#FFF', borderColor: '#EEF0F5', borderWidth: 1, borderRadius: 16, padding: 15 },
  header: { flexDirection: 'row', alignItems: 'center', justifyContent: 'space-between', paddingBottom: 3 }, headerCopy: { flex: 1 }, greeting: { color: '#8F95A6', fontSize: 9, letterSpacing: 1.15, fontWeight: '800' }, name: { color: '#252943', fontSize: 24, fontWeight: '800', letterSpacing: -0.6, marginTop: 4 }, wave: { color: '#E5A640', fontSize: 18 }, role: { color: '#9096A7', fontSize: 10, marginTop: 4 }, bell: { width: 40, height: 40, borderRadius: 14, backgroundColor: '#FFF', borderWidth: 1, borderColor: '#EEF0F5', alignItems: 'center', justifyContent: 'center' }, bellIcon: { color: '#555B70', fontSize: 21 }, bellDot: { position: 'absolute', width: 7, height: 7, borderRadius: 4, backgroundColor: '#F17A78', right: 8, top: 8, borderWidth: 1, borderColor: '#FFF' },
  sectionTitleRow: { flexDirection: 'row', alignItems: 'center', justifyContent: 'space-between', marginBottom: 12 }, sectionTitle: { color: '#2B2F49', fontSize: 14, fontWeight: '800', letterSpacing: -0.2 }, sectionAction: { color: '#625BD6', fontSize: 9, fontWeight: '700' }, sectionArrow: { fontSize: 15 }, metricCard: { flex: 1, borderRadius: 15, borderWidth: 1, borderColor: '#EEF0F5', backgroundColor: '#FFF', paddingHorizontal: 12, paddingTop: 12, paddingBottom: 12, minHeight: 132 }, metricTop: { flexDirection: 'row', alignItems: 'center', justifyContent: 'space-between', marginBottom: 9 }, metricIcon: { width: 29, height: 29, borderRadius: 9, alignItems: 'center', justifyContent: 'center' }, metricGlyph: { fontSize: 14, fontWeight: '800' }, metricMore: { color: '#B8BDCA', fontSize: 17, lineHeight: 15 }, metricValue: { color: '#252943', fontSize: 21, fontWeight: '800', letterSpacing: -0.6 }, metricLabel: { color: '#6E7589', fontSize: 10, fontWeight: '700', marginTop: 2 }, metricChange: { color: '#9AA0AE', fontSize: 8, marginTop: 6 }, avatar: { alignItems: 'center', justifyContent: 'center' }, avatarText: { fontWeight: '800' }, empty: { alignItems: 'center', paddingVertical: 24 }, emptyIcon: { width: 46, height: 46, borderRadius: 16, backgroundColor: '#F0EEFF', alignItems: 'center', justifyContent: 'center' }, emptyGlyph: { color: '#625BD6', fontSize: 20 }, emptyTitle: { color: '#2C304A', fontSize: 13, fontWeight: '800', marginTop: 11 }, emptyDetail: { color: '#8E94A5', fontSize: 10, marginTop: 5, textAlign: 'center' },
});
